<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

class AgreementController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        return $this->renderView('agreements/index', [
            'pageTitle'    => 'Agreements & Document Vault',
            'pageSubtitle' => 'Rent & sale agreement templates, renewal, termination & automated 60/45/30/15/7-day expiry alerts',
            'properties'   => $db->table('properties')->select('id, property_code, title, owner_id, expected_rent, security_deposit')->where('deleted_at', null)->get()->getResultArray(),
            'owners'       => $db->table('owners o')->select('o.id, o.owner_code, c.full_name')->join('customers c', 'c.id = o.customer_id')->get()->getResultArray(),
            'tenants'      => $db->table('tenants t')->select('t.id, t.tenant_code, c.full_name')->join('customers c', 'c.id = t.customer_id')->get()->getResultArray(),
            'deals'        => $db->table('deals')->select('id, deal_code')->get()->getResultArray(),
            'vaultDocs'    => $db->table('property_documents pd')->select('pd.*, p.property_code, dt.name as doc_type_name')->join('properties p', 'p.id = pd.property_id')->join('document_types dt', 'dt.id = pd.document_type_id', 'left')->orderBy('pd.id', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $rows = $this->db->table('agreements a')
            ->select('a.*, p.property_code, p.title as property_title, oc.full_name as owner_name, tc.full_name as tenant_name')
            ->join('properties p', 'p.id = a.property_id')
            ->join('owners o', 'o.id = a.owner_id', 'left')
            ->join('customers oc', 'oc.id = o.customer_id', 'left')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->join('customers tc', 'tc.id = t.customer_id', 'left')
            ->orderBy('a.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveAjax()
    {
        if (! has_permission('agreements.create')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $propId = (int) $this->request->getPost('property_id');
        if (! $propId) {
            return $this->jsonError('Property is required.', 422);
        }
        $prop = $this->db->table('properties')->where('id', $propId)->get()->getRowArray();
        $tenantId = (int) $this->request->getPost('tenant_id') ?: null;
        $tenant = $tenantId ? $this->db->table('tenants')->where('id', $tenantId)->get()->getRowArray() : null;

        $code = generate_code('AGR-' . date('Y'), 'agreements', 'agreement_code', 3);
        $now  = date('Y-m-d H:i:s');
        $type = (string) ($this->request->getPost('agreement_type') ?: 'Leave & License');
        $tpl  = (string) ($this->request->getPost('template_name') ?: 'Standard Residential Leave & License');
        $rent  = (float) $this->request->getPost('monthly_rent');
        $dep   = (float) $this->request->getPost('security_deposit');
        $start = $this->request->getPost('start_date') ?: date('Y-m-d');
        $end   = $this->request->getPost('end_date') ?: null;

        if ($end && strtotime($end) <= strtotime($start)) {
            return $this->jsonError('Agreement end date must be after start date.', 422);
        }
        if ($type !== 'Sale Agreement') {
            $conflict = $this->db->table('agreements')->where('property_id', $propId)->whereIn('status', ['Active', 'Expiring Soon'])->get()->getRowArray();
            if ($conflict) {
                return $this->jsonError("Property {$prop['property_code']} already has an active agreement ({$conflict['agreement_code']}). Renew or terminate it first.", 422);
            }
        }

        $termsHtml = "<p><strong>{$tpl}</strong> executed for property <strong>{$prop['property_code']} - {$prop['title']}</strong> starting {$start}" . ($end ? " until {$end}" : '') . ". Monthly Rent: " . format_inr($rent) . ", Security Deposit: " . format_inr($dep) . ".</p>";

        $this->db->table('agreements')->insert([
            'agreement_code'     => $code,
            'deal_id'            => (int) $this->request->getPost('deal_id') ?: null,
            'property_id'        => $propId,
            'owner_id'           => (int) ($this->request->getPost('owner_id') ?: ($prop['owner_id'] ?? 0)) ?: null,
            'tenant_id'          => $tenantId,
            'customer_id'        => $tenant['customer_id'] ?? null,
            'agreement_type'     => $type,
            'template_name'      => $tpl,
            'start_date'         => $start,
            'end_date'           => $end,
            'lock_in_months'     => (int) ($this->request->getPost('lock_in_months') ?: 6),
            'notice_period_days' => (int) ($this->request->getPost('notice_period_days') ?: 30),
            'monthly_rent'       => $rent,
            'security_deposit'   => $dep,
            'escalation_percent' => (float) ($this->request->getPost('escalation_percent') ?: 5.0),
            'terms_html'         => $termsHtml,
            'status'             => 'Active',
            'created_by'         => $this->currentUserId(),
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);
        $id = (int) $this->db->insertID();
        if ($type !== 'Sale Agreement') {
            $this->db->table('properties')->where('id', $propId)->update(['status' => 'Rented', 'updated_at' => $now]);
        }
        log_audit('CREATE', 'agreements', 'agreement', $id, "Generated agreement {$code}");
        return $this->jsonSuccess(['id' => $id], "Agreement {$code} generated.");
    }

    public function renewAjax(int $id)
    {
        if (! has_permission('agreements.renew')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $old = $this->db->table('agreements')->where('id', $id)->get()->getRowArray();
        if (! $old) {
            return $this->jsonError('Agreement not found.', 404);
        }
        $now = date('Y-m-d H:i:s');
        $esc = (float) ($old['escalation_percent'] ?: 5.0);
        $newRent = round((float) $old['monthly_rent'] * (1 + $esc / 100), 2);
        $newStart = $old['end_date'] ? date('Y-m-d', strtotime($old['end_date'] . ' +1 day')) : date('Y-m-d');
        $newEnd   = date('Y-m-d', strtotime($newStart . ' +11 months'));
        $newCode  = generate_code('AGR-' . date('Y'), 'agreements', 'agreement_code', 3);

        $this->db->table('agreements')->where('id', $id)->update(['status' => 'Renewed', 'updated_at' => $now]);
        $this->db->table('agreements')->insert([
            'agreement_code'          => $newCode,
            'deal_id'                 => $old['deal_id'],
            'property_id'             => $old['property_id'],
            'owner_id'                => $old['owner_id'],
            'tenant_id'               => $old['tenant_id'],
            'customer_id'             => $old['customer_id'],
            'agreement_type'          => $old['agreement_type'],
            'template_name'           => $old['template_name'],
            'start_date'              => $newStart,
            'end_date'                => $newEnd,
            'lock_in_months'          => $old['lock_in_months'],
            'notice_period_days'      => $old['notice_period_days'],
            'monthly_rent'            => $newRent,
            'security_deposit'        => $old['security_deposit'],
            'escalation_percent'      => $esc,
            'terms_html'              => $old['terms_html'],
            'status'                  => 'Active',
            'renewal_of_agreement_id' => $id,
            'created_by'              => $this->currentUserId(),
            'created_at'              => $now,
            'updated_at'              => $now,
        ]);
        $newId = (int) $this->db->insertID();
        log_audit('RENEW', 'agreements', 'agreement', $newId, "Renewed {$old['agreement_code']} into {$newCode} with {$esc}% escalation");
        return $this->jsonSuccess(['id' => $newId], "Agreement renewed as {$newCode} (Rent: " . format_inr($newRent) . ").");
    }

    public function terminateAjax(int $id)
    {
        if (! has_permission('agreements.terminate')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $ag = $this->db->table('agreements')->where('id', $id)->get()->getRowArray();
        if (! $ag) {
            return $this->jsonError('Agreement not found.', 404);
        }
        $now = date('Y-m-d H:i:s');
        $reason = trim((string) $this->request->getPost('reason')) ?: 'Mutual termination';
        $this->db->table('agreements')->where('id', $id)->update([
            'status'             => 'Terminated',
            'termination_reason' => $reason,
            'terminated_at'      => date('Y-m-d'),
            'updated_at'         => $now,
        ]);
        $this->db->table('properties')->where('id', $ag['property_id'])->update(['status' => 'Available', 'updated_at' => $now]);
        log_audit('TERMINATE', 'agreements', 'agreement', $id, "Terminated {$ag['agreement_code']}: {$reason}");
        return $this->jsonSuccess([], "Agreement {$ag['agreement_code']} terminated & property marked Available.");
    }

    public function runExpiryAlertsAjax()
    {
        $rawIntervals = get_setting('expiry_alert_days', [60, 45, 30, 15, 7]);
        $intervals    = is_array($rawIntervals) ? array_map('intval', $rawIntervals) : array_map('intval', explode(',', (string) $rawIntervals));
        if (empty($intervals)) {
            $intervals = [60, 45, 30, 15, 7];
        }
        rsort($intervals);
        $maxWindow = max($intervals);

        $rows = $this->db->table('agreements a')
            ->select('a.*, p.property_code, p.title as property_title, o.user_id as owner_user_id, t.user_id as tenant_user_id')
            ->join('properties p', 'p.id = a.property_id')
            ->join('owners o', 'o.id = a.owner_id', 'left')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->where('a.end_date !=', null)
            ->whereIn('a.status', ['Active', 'Expiring Soon'])
            ->get()->getResultArray();

        $sentCount = 0;
        foreach ($rows as $ag) {
            $daysLeft = (int) floor((strtotime($ag['end_date']) - strtotime(date('Y-m-d'))) / 86400);
            if ($daysLeft < 0 || $daysLeft > $maxWindow) {
                continue;
            }
            $this->db->table('agreements')->where('id', $ag['id'])->update(['status' => 'Expiring Soon']);
            foreach ($intervals as $d) {
                $col = "alert_{$d}_sent";
                if ($daysLeft <= $d && (! array_key_exists($col, $ag) || empty($ag[$col]))) {
                    $msg = "Agreement {$ag['agreement_code']} ({$ag['property_code']}) expires in {$daysLeft} days on {$ag['end_date']}.";
                    if (! empty($ag['owner_user_id'])) {
                        push_notification((int) $ag['owner_user_id'], "{$d}-Day Expiry Alert (Owner)", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/portal', 'WhatsApp', 'Demo Queued');
                    }
                    if (! empty($ag['tenant_user_id'])) {
                        push_notification((int) $ag['tenant_user_id'], "{$d}-Day Expiry Alert (Tenant)", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/portal', 'WhatsApp', 'Demo Queued');
                    }
                    push_notification(1, "Agreement Expiry ({$d}d): {$ag['agreement_code']}", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/agreements');
                    if (array_key_exists($col, $ag)) {
                        $this->db->table('agreements')->where('id', $ag['id'])->update([$col => 1]);
                    }
                    $sentCount++;
                    break;
                }
            }
        }
        return $this->jsonSuccess(['alerts_dispatched' => $sentCount, 'intervals' => $intervals], "Expiry check completed across intervals (" . implode('/', $intervals) . " days). {$sentCount} alert(s) dispatched.");
    }

    public function pdf(int $id)
    {
        $ag = $this->db->table('agreements a')
            ->select('a.*, p.property_code, p.title as property_title, oc.full_name as owner_name, tc.full_name as tenant_name')
            ->join('properties p', 'p.id = a.property_id')
            ->join('owners o', 'o.id = a.owner_id', 'left')
            ->join('customers oc', 'oc.id = o.customer_id', 'left')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->join('customers tc', 'tc.id = t.customer_id', 'left')
            ->where('a.id', $id)->get()->getRowArray();
        if (! $ag) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Agreement not found');
        }
        if ($this->currentRole() === 'owner' && (int) $ag['owner_id'] !== (int) $this->getLinkedOwnerId()) {
            return $this->denyAccess('Access denied to this agreement.');
        }
        if ($this->currentRole() === 'tenant' && (int) $ag['tenant_id'] !== (int) $this->getLinkedTenantId()) {
            return $this->denyAccess('Access denied to this agreement.');
        }
        $html = view('pdf/agreement', ['ag' => $ag, 'companyName' => get_setting('company_name', 'Balaji Realty')]);
        return (new ExportService())->streamPdf($html, $ag['agreement_code'] . '.pdf');
    }
}
