<?php

namespace App\Controllers\Telecaller;

use App\Controllers\BaseController;

class TelecallingController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        $uid = $this->currentUserId();
        $leadBuilder = $db->table('leads l')
            ->select('l.*, s.name as stage_name, l.next_followup_at')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left');
        if (in_array($this->currentRole(), ['staff', 'telecaller'], true)) {
            $leadBuilder->groupStart()
                ->where('l.assigned_telecaller_id', $uid)
                ->orWhere('l.assigned_staff_id', $uid)
                ->groupEnd();
        }

        $paymentReminders = $db->table('invoices i')
            ->select('i.*, c.full_name as customer_name, c.mobile')
            ->join('customers c', 'c.id = i.customer_id')
            ->whereIn('i.status', ['Overdue', 'Partially Paid', 'Pending'])
            ->orderBy('i.due_date', 'ASC')->limit(8)->get()->getResultArray();

        $expiryCalls = $db->table('agreements a')
            ->select('a.*, p.property_code, c.full_name as tenant_name, c.mobile as tenant_mobile')
            ->join('properties p', 'p.id = a.property_id')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->join('customers c', 'c.id = t.customer_id', 'left')
            ->where('a.end_date !=', null)
            ->where('a.end_date <=', date('Y-m-d', strtotime('+60 days')))
            ->whereIn('a.status', ['Active', 'Expiring Soon'])
            ->get()->getResultArray();

        $followupCalendar = $db->table('followups f')
            ->select('f.*, l.lead_code, l.customer_name, l.mobile')
            ->join('leads l', 'l.id = f.lead_id')
            ->where('f.user_id', $uid)
            ->orderBy('f.scheduled_at', 'ASC')->limit(15)->get()->getResultArray();

        $today = date('Y-m-d');
        $now   = date('Y-m-d H:i:s');
        $callScope = static function ($builder) use ($uid) {
            if (in_array(user_role(), ['staff', 'telecaller'], true)) {
                $builder->where('telecaller_id', $uid);
            }
            return $builder;
        };
        $stats = [
            'daily_calls'         => $callScope($db->table('call_logs'))->like('called_at', $today, 'after')->countAllResults(),
            'pending_callbacks'   => $callScope($db->table('call_logs'))->whereIn('outcome', ['Call Back', 'Call Back Later'])->countAllResults(),
            'successful_connects' => $callScope($db->table('call_logs'))->whereIn('outcome', ['Interested', 'Site Visit Required', 'Converted'])->countAllResults(),
            'conversions'         => $callScope($db->table('call_logs'))->where('outcome', 'Converted')->countAllResults(),
            'overdue_followups'   => $db->table('leads')->groupStart()->where('assigned_telecaller_id', $uid)->orWhere('assigned_staff_id', $uid)->groupEnd()->where('next_followup_at <', $now)->where('status', 'Active')->countAllResults(),
        ];

        return $this->renderView('telecaller/desk', [
            'pageTitle'        => 'Telecalling Desk (Authorized Staff Workspace)',
            'pageSubtitle'     => 'Calling list, follow-up calendar, callbacks, payment dues & agreement expiry calls',
            'leads'            => $leadBuilder->orderBy('l.id', 'DESC')->get()->getResultArray(),
            'paymentReminders' => $paymentReminders,
            'expiryCalls'      => $expiryCalls,
            'followupCalendar' => $followupCalendar,
            'stats'            => $stats,
        ]);
    }

    public function listCallsAjax()
    {
        $builder = $this->db->table('call_logs cl')
            ->select('cl.*, l.lead_code, l.customer_name, u.full_name as caller_name')
            ->join('leads l', 'l.id = cl.lead_id', 'left')
            ->join('users u', 'u.id = cl.telecaller_id');
        if ($this->currentRole() === 'telecaller' || $this->currentRole() === 'staff') {
            $builder->where('cl.telecaller_id', $this->currentUserId());
        }
        return $this->jsonSuccess($builder->orderBy('cl.called_at', 'DESC')->limit(50)->get()->getResultArray());
    }

    public function logCallAjax()
    {
        $phone   = trim((string) $this->request->getPost('phone_number'));
        $outcome = (string) ($this->request->getPost('outcome') ?: 'Interested');
        $leadId  = (int) $this->request->getPost('lead_id') ?: null;
        if ($phone === '') {
            return $this->jsonError('Phone number is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $nextCb = $this->request->getPost('next_callback_at') ?: null;
        $this->db->table('call_logs')->insert([
            'lead_id'          => $leadId,
            'telecaller_id'    => $this->currentUserId(),
            'phone_number'     => $phone,
            'call_direction'   => (string) ($this->request->getPost('call_direction') ?: 'Outbound'),
            'call_type'        => (string) ($this->request->getPost('call_type') ?: 'Inquiry'),
            'outcome'          => $outcome,
            'duration_seconds' => (int) $this->request->getPost('duration_seconds'),
            'notes'            => trim((string) $this->request->getPost('notes')) ?: null,
            'next_callback_at' => $nextCb ? str_replace('T', ' ', $nextCb) : null,
            'called_at'        => $now,
            'created_at'       => $now,
        ]);
        $callLogId = (int) $this->db->insertID();
        if ($leadId && $nextCb) {
            $nextCbSql = str_replace('T', ' ', $nextCb);
            $this->db->table('leads')->where('id', $leadId)->update(['next_followup_at' => $nextCbSql, 'updated_at' => $now]);
            $this->db->table('followups')->insert([
                'lead_id'       => $leadId,
                'user_id'       => $this->currentUserId(),
                'followup_type' => 'Call',
                'scheduled_at'  => $nextCbSql,
                'status'        => 'Pending',
                'notes'         => trim((string) $this->request->getPost('notes')) ?: "Scheduled callback ({$outcome})",
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
        if ($leadId && $outcome === 'Converted') {
            $this->db->table('leads')->where('id', $leadId)->update(['status' => 'Converted', 'updated_at' => $now]);
        }
        log_audit('CALL_LOG', 'telecalling', 'call_log', $callLogId, "Logged {$outcome} call to {$phone}");
        return $this->jsonSuccess([], "Call logged ({$outcome}).");
    }
}
