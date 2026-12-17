<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class LeadController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        return $this->renderView('leads/index', [
            'pageTitle'       => 'Leads & Inquiries CRM',
            'pageSubtitle'    => 'Lead capture, duplicate detection, consent links, follow-ups & site visits',
            'sources'         => $db->table('lead_sources')->where('is_active', 1)->get()->getResultArray(),
            'leadTypes'       => $db->table('lead_types')->where('is_active', 1)->get()->getResultArray(),
            'serviceTypes'    => $db->table('service_types')->where('is_active', 1)->get()->getResultArray(),
            'propertyTypes'   => $db->table('property_types')->where('is_active', 1)->get()->getResultArray(),
            'zones'           => $db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'stages'          => $db->table('inquiry_stages')->where('is_active', 1)->orderBy('sort_order')->get()->getResultArray(),
            'properties'      => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'staffUsers'      => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
            'telecallers'     => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['telecaller', 'staff'])->where('u.is_active', 1)->get()->getResultArray(),
            'channelPartners' => $db->table('channel_partners')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $builder = $this->db->table('leads l')
            ->select('l.*, ls.name as source_name, st.name as service_name, s.name as stage_name, s.color as stage_color, su.full_name as staff_name, tu.full_name as telecaller_name, p.property_code, loc.name as location_name')
            ->join('lead_sources ls', 'ls.id = l.lead_source_id', 'left')
            ->join('service_types st', 'st.id = l.service_type_id', 'left')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('users su', 'su.id = l.assigned_staff_id', 'left')
            ->join('users tu', 'tu.id = l.assigned_telecaller_id', 'left')
            ->join('properties p', 'p.id = l.preferred_property_id', 'left')
            ->join('locations loc', 'loc.id = l.preferred_location_id', 'left');

        $role = $this->currentRole();
        if ($role === 'staff') {
            $builder->where('l.assigned_staff_id', $this->currentUserId());
        } elseif ($role === 'telecaller') {
            $builder->where('l.assigned_telecaller_id', $this->currentUserId());
        } elseif ($role === 'channel_partner') {
            $builder->where('l.channel_partner_id', $this->getLinkedChannelPartnerId() ?? 0);
        }

        if ($q = trim((string) $this->request->getGet('q'))) {
            $builder->groupStart()
                ->like('l.customer_name', $q)
                ->orLike('l.lead_code', $q)
                ->orLike('l.mobile', $q)
                ->orLike('l.email', $q)
                ->groupEnd();
        }
        if ($stageId = (int) $this->request->getGet('stage_id')) {
            $builder->where('l.stage_id', $stageId);
        }
        if ($priority = trim((string) $this->request->getGet('priority'))) {
            $builder->where('l.priority', $priority);
        }

        $rows = $builder->orderBy('l.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function checkDuplicateAjax()
    {
        $mobile = trim((string) $this->request->getGet('mobile'));
        $email  = strtolower(trim((string) $this->request->getGet('email')));
        $excludeId = (int) $this->request->getGet('exclude_id');
        if ($mobile === '' && $email === '') {
            return $this->jsonSuccess(['duplicates' => []]);
        }
        $builder = $this->db->table('leads')->select('id, lead_code, customer_name, mobile, email, status');
        if ($excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }
        $builder->groupStart();
        if ($mobile !== '') {
            $builder->where('mobile', $mobile);
        }
        if ($email !== '') {
            $mobile !== '' ? $builder->orWhere('LOWER(email)', $email) : $builder->where('LOWER(email)', $email);
        }
        $builder->groupEnd();
        return $this->jsonSuccess(['duplicates' => $builder->get()->getResultArray()]);
    }

    public function saveAjax()
    {
        if (! has_permission('leads.create') && ! has_permission('leads.edit')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $rules = [
            'customer_name' => 'required|min_length[2]',
            'mobile'        => 'required|min_length[8]',
        ];
        if (! $this->validate($rules)) {
            return $this->jsonError('Customer name and mobile are required.', 422, $this->validator->getErrors());
        }

        $id     = (int) $this->request->getPost('id');
        $mobile = trim((string) $this->request->getPost('mobile'));
        $email  = strtolower(trim((string) $this->request->getPost('email'))) ?: null;
        $now    = date('Y-m-d H:i:s');

        // Duplicate detection
        $dupQuery = $this->db->table('leads')->where('id !=', $id)->groupStart()->where('mobile', $mobile);
        if ($email) {
            $dupQuery->orWhere('LOWER(email)', $email);
        }
        $dup = $dupQuery->groupEnd()->get()->getRowArray();

        // Auto-assignment if 'auto' or empty
        $staffId = $this->request->getPost('assigned_staff_id');
        if ($staffId === 'auto' || empty($staffId)) {
            $staffPool = $this->db->table('users u')
                ->select('u.id')
                ->join('roles r', 'r.id = u.role_id')
                ->where(['r.slug' => 'staff', 'u.is_active' => 1])
                ->orderBy('RAND()')
                ->get()->getRowArray();
            $staffId = $staffPool ? (int) $staffPool['id'] : $this->currentUserId();
        } else {
            $staffId = (int) $staffId;
        }

        $stageId = (int) ($this->request->getPost('stage_id') ?: 1);
        $stageRow = $this->db->table('inquiry_stages')->where('id', $stageId)->get()->getRowArray();

        // Enforce consent rule if moving directly to consent-required stage on edit
        if ($id > 0 && $stageRow && (int) $stageRow['requires_consent'] === 1 && get_setting('require_consent_for_opportunity', true)) {
            $existing = $this->db->table('leads')->where('id', $id)->get()->getRowArray();
            if ($existing && $existing['consent_status'] !== 'Confirmed') {
                return $this->jsonError('Business rule requires customer Consent Confirmation before moving to ' . $stageRow['name'] . '.', 422);
            }
        }

        $partnerId = (int) $this->request->getPost('channel_partner_id') ?: null;
        if ($this->currentRole() === 'channel_partner') {
            $partnerId = $this->getLinkedChannelPartnerId();
        }

        $data = [
            'customer_name'          => trim((string) $this->request->getPost('customer_name')),
            'mobile'                 => $mobile,
            'email'                  => $email,
            'lead_source_id'         => (int) $this->request->getPost('lead_source_id') ?: null,
            'lead_type_id'           => (int) $this->request->getPost('lead_type_id') ?: null,
            'service_type_id'        => (int) $this->request->getPost('service_type_id') ?: null,
            'property_type_id'       => (int) $this->request->getPost('property_type_id') ?: null,
            'preferred_zone_id'      => (int) $this->request->getPost('preferred_zone_id') ?: null,
            'preferred_location_id'  => (int) $this->request->getPost('preferred_location_id') ?: null,
            'preferred_property_id'  => (int) $this->request->getPost('preferred_property_id') ?: null,
            'budget_min'             => (float) $this->request->getPost('budget_min'),
            'budget_max'             => (float) $this->request->getPost('budget_max'),
            'priority'               => (string) ($this->request->getPost('priority') ?: 'Warm'),
            'stage_id'               => $stageId,
            'assigned_staff_id'      => $staffId,
            'assigned_telecaller_id' => (int) $this->request->getPost('assigned_telecaller_id') ?: 3,
            'channel_partner_id'     => $partnerId,
            'next_followup_at'       => $this->request->getPost('next_followup_at') ?: null,
            'is_duplicate_flagged'   => $dup ? 1 : 0,
            'duplicate_of_lead_id'   => $dup ? (int) $dup['id'] : null,
            'remarks'                => trim((string) $this->request->getPost('remarks')) ?: null,
            'updated_at'             => $now,
        ];

        if ($id > 0) {
            $this->db->table('leads')->where('id', $id)->update($data);
            log_audit('UPDATE', 'leads', 'lead', $id, "Updated lead #{$id} ({$data['customer_name']})");
            return $this->jsonSuccess(['id' => $id, 'duplicate' => $dup], 'Lead updated.' . ($dup ? ' Note: Matching mobile/email found on ' . $dup['lead_code'] : ''));
        }

        $code = generate_code('LD-' . date('Y'), 'leads', 'lead_code', 3);
        $data['lead_code']     = $code;
        $data['consent_token'] = 'cns-' . bin2hex(random_bytes(8));
        $data['consent_status'] = 'Pending';
        $data['status']        = 'Active';
        $data['created_by']    = $this->currentUserId();
        $data['created_at']    = $now;
        $this->db->table('leads')->insert($data);
        $leadId = (int) $this->db->insertID();

        // Create corresponding inquiry record
        $this->db->table('inquiries')->insert([
            'inquiry_code'           => generate_code('INQ-' . date('Y'), 'inquiries', 'inquiry_code', 3),
            'lead_id'                => $leadId,
            'property_id'            => $data['preferred_property_id'],
            'service_type_id'        => $data['service_type_id'],
            'stage_id'               => $stageId,
            'assigned_staff_id'      => $staffId,
            'assigned_telecaller_id' => $data['assigned_telecaller_id'],
            'channel_partner_id'     => $partnerId,
            'budget'                 => $data['budget_max'] ?: $data['budget_min'],
            'requirement_notes'      => $data['remarks'],
            'status'                 => 'Open',
            'created_at'             => $now,
            'updated_at'             => $now,
        ]);

        if ($partnerId) {
            $cp = $this->db->table('channel_partners')->where('id', $partnerId)->get()->getRowArray();
            $this->db->table('referrals')->insert([
                'channel_partner_id' => $partnerId,
                'lead_id'            => $leadId,
                'property_id'        => $data['preferred_property_id'],
                'referral_code_used' => $cp['referral_code'] ?? 'DIRECT',
                'status'             => 'Submitted',
                'created_at'         => $now,
                'updated_at'         => $now,
            ]);
        }

        if ($staffId) {
            push_notification($staffId, 'New Lead Assigned: ' . $code, "Lead {$data['customer_name']} ({$data['priority']}) assigned to you.", 'Info', 'lead', $leadId, '/leads');
        }
        log_audit('CREATE', 'leads', 'lead', $leadId, "Created lead {$code} ({$data['customer_name']})");
        return $this->jsonSuccess(['id' => $leadId, 'lead_code' => $code, 'duplicate' => $dup], "Lead {$code} created." . ($dup ? " Duplicate warning: matches {$dup['lead_code']}." : ''), 201);
    }

    public function kanban()
    {
        $stages = $this->db->table('inquiry_stages')->where('is_active', 1)->orderBy('sort_order')->get()->getResultArray();
        $builder = $this->db->table('leads l')
            ->select('l.*, su.full_name as staff_name, p.property_code')
            ->join('users su', 'su.id = l.assigned_staff_id', 'left')
            ->join('properties p', 'p.id = l.preferred_property_id', 'left');
        if ($this->currentRole() === 'staff') {
            $builder->where('l.assigned_staff_id', $this->currentUserId());
        } elseif ($this->currentRole() === 'telecaller') {
            $builder->where('l.assigned_telecaller_id', $this->currentUserId());
        }
        $leads = $builder->orderBy('l.id', 'DESC')->get()->getResultArray();

        $grouped = [];
        foreach ($stages as $s) {
            $grouped[$s['id']] = [];
        }
        foreach ($leads as $l) {
            $grouped[$l['stage_id']][] = $l;
        }

        return $this->renderView('leads/kanban', [
            'pageTitle'    => 'Inquiry Kanban Pipeline',
            'pageSubtitle' => 'Visual stage-by-stage progression with consent rule enforcement',
            'stages'       => $stages,
            'grouped'      => $grouped,
        ]);
    }

    public function moveStageAjax(int $id)
    {
        $stageId = (int) $this->request->getPost('stage_id');
        $lead = $this->db->table('leads')->where('id', $id)->get()->getRowArray();
        $stage = $this->db->table('inquiry_stages')->where('id', $stageId)->get()->getRowArray();
        if (! $lead || ! $stage) {
            return $this->jsonError('Lead or stage not found.', 404);
        }

        if ((int) $stage['requires_consent'] === 1 && get_setting('require_consent_for_opportunity', true) && $lead['consent_status'] !== 'Confirmed') {
            return $this->jsonError("Customer consent is required before moving {$lead['lead_code']} to {$stage['name']}. Send consent link first.", 422);
        }

        $status = $lead['status'];
        if ($stage['slug'] === 'deal-successful') {
            $status = 'Converted';
        } elseif ($stage['slug'] === 'unsuccessful') {
            $status = 'Lost';
        } elseif ($stage['slug'] === 'on-hold') {
            $status = 'On Hold';
        } else {
            $status = 'Active';
        }

        $this->db->table('leads')->where('id', $id)->update([
            'stage_id'   => $stageId,
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->table('inquiries')->where('lead_id', $id)->update(['stage_id' => $stageId, 'updated_at' => date('Y-m-d H:i:s')]);
        log_audit('STAGE_CHANGE', 'leads', 'lead', $id, "Moved {$lead['lead_code']} to stage {$stage['name']}");
        return $this->jsonSuccess([], "Moved to {$stage['name']}.");
    }

    public function sendConsentInviteAjax(int $id)
    {
        $lead = $this->db->table('leads')->where('id', $id)->get()->getRowArray();
        if (! $lead) {
            return $this->jsonError('Lead not found.', 404);
        }
        $channel = (string) ($this->request->getPost('channel') ?: 'WhatsApp');
        $token = $lead['consent_token'] ?: ('cns-' . bin2hex(random_bytes(8)));
        $this->db->table('leads')->where('id', $id)->update(['consent_token' => $token, 'consent_channel' => $channel]);
        $consentUrl = base_url('consent/' . $token);

        push_notification($this->currentUserId(), "Consent Invite Sent (Demo Mode: {$channel})", "Consent link generated for {$lead['customer_name']}: {$consentUrl}", 'Info', 'lead', $id, '/leads', $channel, 'Demo Queued');
        log_audit('CONSENT_INVITE', 'leads', 'lead', $id, "Generated consent invite via {$channel} (Demo Mode)");

        return $this->jsonSuccess(['consent_url' => $consentUrl, 'channel' => $channel], "Consent link ready ({$channel} Demo Mode).");
    }

    public function addFollowupAjax(int $id)
    {
        $now = date('Y-m-d H:i:s');
        $scheduled = $this->request->getPost('scheduled_at') ?: $now;
        $this->db->table('followups')->insert([
            'lead_id'      => $id,
            'user_id'      => $this->currentUserId(),
            'followup_type'=> (string) ($this->request->getPost('followup_type') ?: 'Call'),
            'scheduled_at' => $scheduled,
            'status'       => 'Pending',
            'notes'        => trim((string) $this->request->getPost('notes')),
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
        $this->db->table('leads')->where('id', $id)->update(['next_followup_at' => $scheduled, 'updated_at' => $now]);
        return $this->jsonSuccess([], 'Follow-up scheduled.');
    }

    public function addSiteVisitAjax(int $id)
    {
        $lead = $this->db->table('leads')->where('id', $id)->get()->getRowArray();
        $propId = (int) ($this->request->getPost('property_id') ?: ($lead['preferred_property_id'] ?? 0));
        if (! $propId) {
            return $this->jsonError('Please select a property for the site visit.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('site_visits')->insert([
            'lead_id'      => $id,
            'property_id'  => $propId,
            'customer_id'  => $lead['customer_id'] ?? null,
            'staff_id'     => $this->currentUserId(),
            'scheduled_at' => $this->request->getPost('scheduled_at') ?: $now,
            'status'       => (string) ($this->request->getPost('status') ?: 'Scheduled'),
            'interest_rating' => (int) $this->request->getPost('interest_rating') ?: null,
            'feedback'     => trim((string) $this->request->getPost('feedback')) ?: null,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
        return $this->jsonSuccess([], 'Site visit logged.');
    }

    // Public Customer Consent / Subscription Endpoint
    public function publicConsent(string $token)
    {
        $lead = $this->db->table('leads l')
            ->select('l.*, p.title as property_title, p.property_code, st.name as service_name')
            ->join('properties p', 'p.id = l.preferred_property_id', 'left')
            ->join('service_types st', 'st.id = l.service_type_id', 'left')
            ->where('l.consent_token', $token)->get()->getRowArray();
        if (! $lead) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Consent link invalid or expired.');
        }
        return view('leads/consent_public', ['lead' => $lead, 'companyName' => get_setting('company_name', 'Balaji Realty')]);
    }

    public function submitPublicConsent(string $token)
    {
        $lead = $this->db->table('leads')->where('consent_token', $token)->get()->getRowArray();
        if (! $lead) {
            return redirect()->back()->with('error', 'Invalid token.');
        }
        $choice = $this->request->getPost('decision') === 'Confirmed' ? 'Confirmed' : 'Declined';
        $now = date('Y-m-d H:i:s');
        $this->db->table('leads')->where('id', $lead['id'])->update([
            'consent_status'       => $choice,
            'consent_responded_at' => $now,
            'consent_ip'           => $this->request->getIPAddress(),
            'updated_at'           => $now,
        ]);
        $this->db->table('inquiries')->where('lead_id', $lead['id'])->update(['consent_confirmed' => $choice === 'Confirmed' ? 1 : 0]);
        if ($lead['assigned_staff_id']) {
            push_notification((int) $lead['assigned_staff_id'], "Customer Consent {$choice}", "{$lead['customer_name']} ({$lead['lead_code']}) responded: {$choice}.", $choice === 'Confirmed' ? 'Success' : 'Warning', 'lead', (int) $lead['id'], '/leads');
        }
        return redirect()->to(base_url('consent/' . $token))->with('success', "Thank you! Your response ({$choice}) has been recorded.");
    }
}
