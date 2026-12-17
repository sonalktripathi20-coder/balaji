<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DealController extends BaseController
{
    private array $pipelineStages = [
        'New Inquiry', 'Contacted', 'Interested', 'Site Visit Scheduled',
        'Negotiation', 'Documentation', 'Successful', 'On Hold', 'Unsuccessful',
    ];

    public function index()
    {
        $db = $this->db;
        return $this->renderView('deals/index', [
            'pageTitle'       => 'Deals & Opportunities',
            'pageSubtitle'    => 'End-to-end transaction management with property conflict guard & automated commission rules',
            'customers'       => $db->table('customers')->select('id, customer_code, full_name')->where('deleted_at', null)->get()->getResultArray(),
            'properties'      => $db->table('properties')->select('id, property_code, title, status, owner_id, expected_sale_price, expected_rent')->where('deleted_at', null)->get()->getResultArray(),
            'staffUsers'      => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'operations', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
            'channelPartners' => $db->table('channel_partners')->where('is_active', 1)->get()->getResultArray(),
            'leads'           => $db->table('leads')->select('id, lead_code, customer_name')->where('status', 'Active')->get()->getResultArray(),
            'stages'          => $this->pipelineStages,
        ]);
    }

    public function kanban()
    {
        $builder = $this->db->table('deals d')
            ->select('d.*, c.full_name as customer_name, p.property_code, p.title as property_title, su.full_name as staff_name')
            ->join('customers c', 'c.id = d.customer_id')
            ->join('properties p', 'p.id = d.property_id')
            ->join('users su', 'su.id = d.assigned_staff_id', 'left');
        if ($this->currentRole() === 'staff') {
            $builder->where('d.assigned_staff_id', $this->currentUserId());
        } elseif ($this->currentRole() === 'channel_partner') {
            $builder->where('d.channel_partner_id', $this->getLinkedChannelPartnerId() ?? 0);
        }
        $deals = $builder->orderBy('d.id', 'DESC')->get()->getResultArray();

        $grouped = [];
        foreach ($this->pipelineStages as $st) {
            $grouped[$st] = [];
        }
        $aliasMap = [
            'Opportunity Created' => 'New Inquiry',
            'Booking'             => 'Documentation',
            'Deal Successful'     => 'Successful',
            'Deal On Hold'        => 'On Hold',
            'Deal Unsuccessful'   => 'Unsuccessful',
        ];
        foreach ($deals as $d) {
            $key = $aliasMap[$d['stage']] ?? (in_array($d['stage'], $this->pipelineStages, true) ? $d['stage'] : 'New Inquiry');
            $grouped[$key][] = $d;
        }

        $histories = $this->db->table('deal_stage_histories h')
            ->select('h.*, d.deal_code, u.full_name as staff_name')
            ->join('deals d', 'd.id = h.deal_id')
            ->join('users u', 'u.id = h.changed_by', 'left')
            ->orderBy('h.id', 'DESC')->limit(20)->get()->getResultArray();

        return $this->renderView('deals/kanban', [
            'pageTitle'    => 'Visual Deal Pipeline',
            'pageSubtitle' => '9-stage Kanban deal pipeline with timestamped stage-change audit trail',
            'stages'       => $this->pipelineStages,
            'grouped'      => $grouped,
            'histories'    => $histories,
        ]);
    }

    public function moveStageAjax(int $id)
    {
        if (! has_permission('deals.edit') && ! has_permission('deals.approve')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $newStage = trim((string) $this->request->getPost('stage'));
        if (! in_array($newStage, array_merge($this->pipelineStages, ['Deal Successful', 'Deal On Hold', 'Deal Unsuccessful']), true)) {
            return $this->jsonError('Invalid deal stage.', 422);
        }
        $deal = $this->db->table('deals')->where('id', $id)->get()->getRowArray();
        if (! $deal) {
            return $this->jsonError('Deal not found.', 404);
        }
        $now = date('Y-m-d H:i:s');
        $upd = ['stage' => $newStage, 'updated_at' => $now];
        if (in_array($newStage, ['Successful', 'Deal Successful'], true)) {
            $upd['closure_date'] = date('Y-m-d');
        }
        $this->db->table('deals')->where('id', $id)->update($upd);
        $this->db->table('deal_stage_histories')->insert([
            'deal_id'    => $id,
            'old_stage'  => $deal['stage'],
            'new_stage'  => $newStage,
            'changed_by' => $this->currentUserId(),
            'notes'      => trim((string) $this->request->getPost('notes')) ?: "Moved to {$newStage}",
            'created_at' => $now,
        ]);
        $this->applyDealSideEffects($id, (int) $deal['property_id'], $deal['deal_type'], $newStage, (float) $deal['deal_amount'], (int) ($deal['channel_partner_id'] ?? 0), (int) ($deal['assigned_staff_id'] ?? 0));
        log_audit('DEAL_STAGE', 'deals', 'deal', $id, "Moved {$deal['deal_code']} from {$deal['stage']} to {$newStage}");
        return $this->jsonSuccess([], "Deal {$deal['deal_code']} moved to {$newStage}.");
    }

    public function listAjax()
    {
        $builder = $this->db->table('deals d')
            ->select('d.*, c.full_name as customer_name, p.property_code, p.title as property_title, su.full_name as staff_name, cp.company_name as partner_name')
            ->join('customers c', 'c.id = d.customer_id')
            ->join('properties p', 'p.id = d.property_id')
            ->join('users su', 'su.id = d.assigned_staff_id', 'left')
            ->join('channel_partners cp', 'cp.id = d.channel_partner_id', 'left');

        if ($this->currentRole() === 'staff') {
            $builder->where('d.assigned_staff_id', $this->currentUserId());
        } elseif ($this->currentRole() === 'channel_partner') {
            $builder->where('d.channel_partner_id', $this->getLinkedChannelPartnerId() ?? 0);
        }

        if ($stage = trim((string) $this->request->getGet('stage'))) {
            $builder->where('d.stage', $stage);
        }
        $rows = $builder->orderBy('d.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveAjax()
    {
        if (! has_permission('deals.create') && ! has_permission('deals.edit')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $id         = (int) $this->request->getPost('id');
        $propertyId = (int) $this->request->getPost('property_id');
        $customerId = (int) $this->request->getPost('customer_id');
        $stage      = (string) ($this->request->getPost('stage') ?: 'New Inquiry');
        $dealType   = (string) ($this->request->getPost('deal_type') ?: 'Sale');

        if (! $propertyId || ! $customerId) {
            return $this->jsonError('Property and Customer are required.', 422);
        }

        if (! in_array($stage, ['Deal On Hold', 'Deal Unsuccessful', 'On Hold', 'Unsuccessful'], true)) {
            $conflict = $this->db->table('deals')
                ->where('property_id', $propertyId)
                ->where('id !=', $id)
                ->whereNotIn('stage', ['Deal On Hold', 'Deal Unsuccessful', 'On Hold', 'Unsuccessful'])
                ->get()->getRowArray();
            if ($conflict) {
                return $this->jsonError("Conflict prevented: Property is already linked to active deal {$conflict['deal_code']} ({$conflict['stage']}).", 409);
            }
        }

        $prop = $this->db->table('properties')->where('id', $propertyId)->get()->getRowArray();
        $dealAmount       = (float) $this->request->getPost('deal_amount');
        $bookingAmount    = (float) $this->request->getPost('booking_amount');
        $securityDeposit  = (float) $this->request->getPost('security_deposit');
        $brokeragePct     = (float) ($this->request->getPost('brokerage_percent') ?: get_setting('default_commission_percent', 2.0));
        $commissionAmount = round($dealAmount * ($brokeragePct / 100), 2);

        $partnerId = (int) $this->request->getPost('channel_partner_id') ?: null;
        [$partnerCommission] = $this->calculatePartnerCommission($dealType, $dealAmount, $partnerId);

        $now = date('Y-m-d H:i:s');
        $isWon = in_array($stage, ['Successful', 'Deal Successful'], true);
        $isLost = in_array($stage, ['Unsuccessful', 'Deal Unsuccessful'], true);

        $data = [
            'lead_id'                   => (int) $this->request->getPost('lead_id') ?: null,
            'customer_id'               => $customerId,
            'owner_id'                  => $prop['owner_id'] ?? null,
            'property_id'               => $propertyId,
            'assigned_staff_id'         => (int) $this->request->getPost('assigned_staff_id') ?: $this->currentUserId(),
            'channel_partner_id'        => $partnerId,
            'deal_type'                 => $dealType,
            'stage'                     => $stage,
            'deal_amount'               => $dealAmount,
            'booking_amount'            => $bookingAmount,
            'security_deposit'          => $securityDeposit,
            'brokerage_percent'         => $brokeragePct,
            'commission_amount'         => $commissionAmount,
            'partner_commission_amount' => $partnerCommission,
            'deal_date'                 => $this->request->getPost('deal_date') ?: date('Y-m-d'),
            'closure_date'              => $isWon ? ($this->request->getPost('closure_date') ?: date('Y-m-d')) : null,
            'cancellation_reason'       => $isLost ? trim((string) $this->request->getPost('cancellation_reason')) : null,
            'notes'                     => trim((string) $this->request->getPost('notes')) ?: null,
            'updated_at'                => $now,
        ];

        $oldStage = null;
        if ($id > 0) {
            $old = $this->db->table('deals')->where('id', $id)->get()->getRowArray();
            $oldStage = $old['stage'] ?? null;
            $this->db->table('deals')->where('id', $id)->update($data);
            $dealId = $id;
            $msg = 'Deal updated successfully.';
            log_audit('UPDATE', 'deals', 'deal', $dealId, "Updated deal #{$dealId} stage to {$stage}");
        } else {
            $code = generate_code('DL-' . date('Y'), 'deals', 'deal_code', 3);
            $data['deal_code']  = $code;
            $data['created_by'] = $this->currentUserId();
            $data['created_at'] = $now;
            $this->db->table('deals')->insert($data);
            $dealId = (int) $this->db->insertID();
            $msg = "Deal {$code} created.";
            log_audit('CREATE', 'deals', 'deal', $dealId, "Created deal {$code} ({$stage})");
        }

        if ($oldStage !== $stage) {
            $this->db->table('deal_stage_histories')->insert([
                'deal_id'    => $dealId,
                'old_stage'  => $oldStage,
                'new_stage'  => $stage,
                'changed_by' => $this->currentUserId(),
                'notes'      => $oldStage ? "Stage updated from {$oldStage} to {$stage}" : "Deal created in {$stage}",
                'created_at' => $now,
            ]);
        }

        $this->applyDealSideEffects($dealId, $propertyId, $dealType, $stage, $dealAmount, $partnerId, (int) $data['assigned_staff_id']);
        return $this->jsonSuccess(['id' => $dealId], $msg);
    }

    private function calculatePartnerCommission(string $dealType, float $dealAmount, ?int $partnerId): array
    {
        if (! $partnerId || $dealAmount <= 0) {
            return [0.0, 0.0, null];
        }
        $rule = $this->db->table('commission_rules')
            ->where('is_active', 1)
            ->where('min_deal_amount <=', $dealAmount)
            ->groupStart()->where('deal_type', $dealType)->orWhere('deal_type', 'All')->groupEnd()
            ->orderBy('deal_type', 'DESC')->orderBy('id', 'DESC')
            ->get()->getRowArray();

        if ($rule) {
            if ($rule['calc_type'] === 'fixed') {
                $amt = (float) $rule['rate_or_amount'];
                $pct = round(($amt / $dealAmount) * 100, 2);
                return [$amt, $pct, $rule];
            }
            $pct = (float) $rule['rate_or_amount'];
            return [round($dealAmount * ($pct / 100), 2), $pct, $rule];
        }

        $cp = $this->db->table('channel_partners')->where('id', $partnerId)->get()->getRowArray();
        $pct = (float) ($cp['commission_rate_percent'] ?? get_setting('default_partner_share_percent', 1.5));
        return [round($dealAmount * ($pct / 100), 2), $pct, null];
    }

    private function applyDealSideEffects(int $dealId, int $propertyId, string $dealType, string $stage, float $dealAmount, ?int $partnerId, int $staffId): void
    {
        $now = date('Y-m-d H:i:s');
        if (in_array($stage, ['Booking', 'Documentation', 'Negotiation'], true)) {
            $this->db->table('properties')->where('id', $propertyId)->update(['status' => 'Reserved', 'updated_at' => $now]);
        } elseif (in_array($stage, ['Successful', 'Deal Successful'], true)) {
            $newPropStatus = $dealType === 'Rent' ? 'Rented' : 'Sold';
            $this->db->table('properties')->where('id', $propertyId)->update(['status' => $newPropStatus, 'updated_at' => $now]);

            if ($partnerId && ! $this->db->table('commissions')->where('deal_id', $dealId)->get()->getRowArray()) {
                [$partnerCommission, $partnerPct, $rule] = $this->calculatePartnerCommission($dealType, $dealAmount, $partnerId);
                if ($partnerCommission > 0) {
                    $tdsPct = (float) get_setting('default_tds_percent', 5.0);
                    $tdsAmt = round($partnerCommission * ($tdsPct / 100), 2);
                    $this->db->table('commissions')->insert([
                        'commission_code'    => generate_code('COM-' . date('Y'), 'commissions', 'commission_code', 3),
                        'channel_partner_id' => $partnerId,
                        'staff_id'           => $staffId ?: null,
                        'deal_id'            => $dealId,
                        'property_id'        => $propertyId,
                        'deal_amount'        => $dealAmount,
                        'commission_percent' => $partnerPct,
                        'commission_amount'  => $partnerCommission,
                        'tds_percent'        => $tdsPct,
                        'tds_amount'         => $tdsAmt,
                        'net_payable'        => round($partnerCommission - $tdsAmt, 2),
                        'approval_status'    => 'Pending',
                        'payout_status'      => 'Pending',
                        'notes'              => $rule ? ('Auto-calculated via rule: ' . $rule['name']) : 'Auto-calculated on deal closure',
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ]);
                    $cp = $this->db->table('channel_partners')->where('id', $partnerId)->get()->getRowArray();
                    if ($cp && ! empty($cp['user_id'])) {
                        push_notification((int) $cp['user_id'], 'Commission Generated', 'Commission of ' . format_inr($partnerCommission) . " generated for deal #{$dealId}.", 'Success', 'deal', $dealId, '/partner/dashboard');
                    }
                }
            }
        }
    }
}
