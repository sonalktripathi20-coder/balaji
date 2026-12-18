<?php

namespace App\Controllers\ChannelPartner;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $partnerId = $this->getLinkedChannelPartnerId();
        $db        = $this->db;
        $uid       = $this->currentUserId();

        $partner = $partnerId ? $db->table('channel_partners')->where('id', $partnerId)->get()->getRowArray() : null;
        $kycDocs = $partnerId ? $db->table('kyc_documents kd')
            ->select('kd.*, dt.name as doc_type_name')
            ->join('document_types dt', 'dt.id = kd.document_type_id', 'left')
            ->where(['kd.entity_type' => 'channel_partner', 'kd.entity_id' => $partnerId])
            ->orderBy('kd.id', 'DESC')->get()->getResultArray() : [];

        // Auto-refresh partner agreement expiry status & collect compliance alerts
        $kycAlerts = [];
        $today     = date('Y-m-d');
        if ($partner) {
            if (! empty($partner['agreement_expiry_date'])) {
                $daysLeft = (int) floor((strtotime($partner['agreement_expiry_date']) - strtotime($today)) / 86400);
                $computedStatus = $daysLeft < 0 ? 'Expired' : ($daysLeft <= 30 ? 'Expiring Soon' : 'Active');
                if ($partner['agreement_status'] !== $computedStatus && ! empty($partner['agreement_file_path'])) {
                    $db->table('channel_partners')->where('id', $partnerId)->update(['agreement_status' => $computedStatus]);
                    $partner['agreement_status'] = $computedStatus;
                }
                if ($daysLeft <= 30) {
                    $kycAlerts[] = [
                        'type'    => $daysLeft < 0 ? 'danger' : 'warning',
                        'title'   => $daysLeft < 0 ? 'Partner Agreement Expired' : "Partner Agreement Expiring in {$daysLeft} Day(s)",
                        'message' => "Agreement {$partner['agreement_code']} expiry date: {$partner['agreement_expiry_date']}. Please upload a renewed agreement.",
                    ];
                    $this->ensureComplianceNotification($uid, 'Agreement Expiry Alert', "Partner agreement {$partner['agreement_code']} is {$computedStatus} (Expiry: {$partner['agreement_expiry_date']}).", 'agreement', $partnerId);
                }
            }
            if (($partner['kyc_status'] ?? '') === 'Rejected') {
                $kycAlerts[] = [
                    'type'    => 'danger',
                    'title'   => 'Partner KYC Rejected',
                    'message' => 'Your KYC requires correction and re-upload. Review rejection reasons below.',
                ];
            }
        }
        foreach ($kycDocs as $doc) {
            if (! empty($doc['expiry_date'])) {
                $daysLeft = (int) floor((strtotime($doc['expiry_date']) - strtotime($today)) / 86400);
                if ($daysLeft <= 30) {
                    $label = $doc['doc_type_name'] ?? ($doc['file_name'] ?? 'KYC Document');
                    $kycAlerts[] = [
                        'type'    => $daysLeft < 0 ? 'danger' : 'warning',
                        'title'   => $daysLeft < 0 ? "KYC Document Expired: {$label}" : "KYC Expiring in {$daysLeft} Day(s): {$label}",
                        'message' => "Doc #{$doc['document_number']} expires on {$doc['expiry_date']}. Please upload a renewed document.",
                    ];
                    $this->ensureComplianceNotification($uid, 'KYC Expiry Alert', "{$label} ({$doc['document_number']}) expiry: {$doc['expiry_date']}.", 'kyc_document', (int) $doc['id']);
                }
            }
        }

        // Enrich referrals with lead status, stage, follow-ups, and site visit status
        $referrals = $partnerId ? $db->table('referrals r')
            ->select('r.*, l.lead_code, l.customer_name, l.mobile, l.status as lead_status, l.priority as lead_priority, l.next_followup_at, l.consent_status, l.is_duplicate_flagged, s.name as stage_name, p.property_code, p.title as property_title, su.full_name as assigned_staff_name,
                (SELECT COUNT(*) FROM site_visits sv WHERE sv.lead_id = r.lead_id) as visit_count,
                (SELECT sv2.status FROM site_visits sv2 WHERE sv2.lead_id = r.lead_id ORDER BY sv2.id DESC LIMIT 1) as latest_visit_status,
                (SELECT sv3.scheduled_at FROM site_visits sv3 WHERE sv3.lead_id = r.lead_id ORDER BY sv3.id DESC LIMIT 1) as latest_visit_date,
                (SELECT COUNT(*) FROM followups fu WHERE fu.lead_id = r.lead_id) as followup_count')
            ->join('leads l', 'l.id = r.lead_id', 'left')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('properties p', 'p.id = r.property_id', 'left')
            ->join('users su', 'su.id = l.assigned_staff_id', 'left')
            ->where('r.channel_partner_id', $partnerId)
            ->orderBy('r.id', 'DESC')->get()->getResultArray() : [];

        $deals = $partnerId ? $db->table('deals d')
            ->select('d.*, p.property_code, p.title as property_title, c.full_name as customer_name, c.mobile as customer_mobile')
            ->join('properties p', 'p.id = d.property_id')
            ->join('customers c', 'c.id = d.customer_id')
            ->where('d.channel_partner_id', $partnerId)
            ->orderBy('d.id', 'DESC')->get()->getResultArray() : [];

        $commissions = $partnerId ? $db->table('commissions co')
            ->select('co.*, d.deal_code, d.deal_type, d.stage as deal_stage, p.property_code, p.title as property_title, cr.name as rule_name')
            ->join('deals d', 'd.id = co.deal_id')
            ->join('properties p', 'p.id = co.property_id')
            ->join('commission_rules cr', 'cr.id = co.rule_id', 'left')
            ->where('co.channel_partner_id', $partnerId)
            ->orderBy('co.id', 'DESC')->get()->getResultArray() : [];

        $paidTotal             = 0.0;
        $pendingTotal          = 0.0;
        $totalCommissionEarned = 0.0;
        $reversedTotal         = 0.0;
        $openDisputeCount      = 0;
        $successfulDeals       = 0;
        $lostDeals             = 0;
        foreach ($commissions as $cm) {
            if ((int) ($cm['is_reversed'] ?? 0) === 1) {
                $reversedTotal += (float) $cm['net_payable'];
                continue;
            }
            $totalCommissionEarned += (float) $cm['net_payable'];
            if ($cm['payout_status'] === 'Paid') {
                $paidTotal += (float) $cm['net_payable'];
            } else {
                $pendingTotal += (float) $cm['net_payable'];
            }
            if (($cm['dispute_status'] ?? 'None') === 'Open') {
                $openDisputeCount++;
            }
        }
        foreach ($deals as $dl) {
            if (in_array($dl['stage'], ['Deal Successful', 'Successful'], true)) {
                $successfulDeals++;
            } elseif (in_array($dl['stage'], ['Deal Unsuccessful', 'Unsuccessful'], true)) {
                $lostDeals++;
            }
        }

        // Monthly Performance Report (last 6 months from live MySQL records)
        $monthlyPerformance = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $monthlyPerformance[$ym] = [
                'month'       => date('M Y', strtotime($ym . '-01')),
                'leads'       => 0,
                'conversions' => 0,
                'earned'      => 0.0,
                'paid'        => 0.0,
            ];
        }
        foreach ($referrals as $r) {
            $ym = substr((string) ($r['created_at'] ?? ''), 0, 7);
            if (isset($monthlyPerformance[$ym])) {
                $monthlyPerformance[$ym]['leads']++;
            }
        }
        foreach ($deals as $d) {
            if (in_array($d['stage'], ['Deal Successful', 'Successful'], true)) {
                $ym = substr((string) ($d['closure_date'] ?: $d['created_at']), 0, 7);
                if (isset($monthlyPerformance[$ym])) {
                    $monthlyPerformance[$ym]['conversions']++;
                }
            }
        }
        foreach ($commissions as $c) {
            if ((int) ($c['is_reversed'] ?? 0) === 1) {
                continue;
            }
            $ym = substr((string) ($c['created_at'] ?? ''), 0, 7);
            if (isset($monthlyPerformance[$ym])) {
                $monthlyPerformance[$ym]['earned'] += (float) $c['net_payable'];
            }
            if ($c['payout_status'] === 'Paid') {
                $pym = substr((string) ($c['paid_at'] ?: $c['updated_at']), 0, 7);
                if (isset($monthlyPerformance[$pym])) {
                    $monthlyPerformance[$pym]['paid'] += (float) $c['net_payable'];
                }
            }
        }

        $notifications = $db->table('notifications')->where('user_id', $uid)->orderBy('id', 'DESC')->limit(8)->get()->getResultArray();
        $commRules     = $db->table('commission_rules')->where('is_active', 1)->orderBy('id', 'DESC')->get()->getResultArray();

        // Derive strictly partner-associated customers & properties (zero visibility into other partners!)
        $myCustomerIds = array_values(array_unique(array_filter(array_column($deals, 'customer_id'))));
        $myCustomers = ! empty($myCustomerIds)
            ? $db->table('customers')->select('id, customer_code, full_name, mobile, email, kyc_status, city')->whereIn('id', $myCustomerIds)->get()->getResultArray()
            : [];

        $associatedPropIds = array_values(array_unique(array_filter(array_merge(
            array_column($referrals, 'property_id'),
            array_column($deals, 'property_id')
        ))));
        $associatedProps = ! empty($associatedPropIds)
            ? $db->table('properties p')->select('p.id, p.property_code, p.title, p.service_category, p.expected_sale_price, p.expected_rent, p.status, l.name as location_name')->join('locations l', 'l.id = p.location_id', 'left')->whereIn('p.id', $associatedPropIds)->get()->getResultArray()
            : [];

        $totalLeads       = count($referrals);
        $activeLeadsCount = count(array_filter($referrals, static fn($r) => ($r['lead_status'] ?? 'Active') === 'Active'));
        $conversionRate   = $totalLeads > 0 ? round(($successfulDeals / $totalLeads) * 100, 1) : 0.0;

        return $this->renderView('channel_partner/dashboard', [
            'pageTitle'             => 'Channel Partner Network Workspace',
            'pageSubtitle'          => 'Your referrals, associated customers & properties, deal status, KYC & commission ledger',
            'partner'               => $partner,
            'kycDocs'               => $kycDocs,
            'kycAlerts'             => $kycAlerts,
            'docTypes'              => $db->table('document_types')->where('is_active', 1)->get()->getResultArray(),
            'referrals'             => $referrals,
            'totalLeads'            => $totalLeads,
            'activeLeadsCount'      => $activeLeadsCount,
            'conversionRate'        => $conversionRate,
            'deals'                 => $deals,
            'myCustomers'           => $myCustomers,
            'associatedProps'       => $associatedProps,
            'commissions'           => $commissions,
            'totalCommissionEarned' => $totalCommissionEarned,
            'paidTotal'             => $paidTotal,
            'pendingTotal'          => $pendingTotal,
            'reversedTotal'         => $reversedTotal,
            'openDisputeCount'      => $openDisputeCount,
            'successfulDeals'       => $successfulDeals,
            'lostDeals'             => $lostDeals,
            'monthlyPerformance'    => array_values($monthlyPerformance),
            'notifications'         => $notifications,
            'commRules'             => $commRules,
            'defaultTdsPercent'     => (float) get_setting('default_tds_percent', 5.0),
            'properties'            => $db->table('properties')->select('id, property_code, title')->where(['status' => 'Available', 'deleted_at' => null])->get()->getResultArray(),
            'serviceTypes'          => $db->table('service_types')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    private function ensureComplianceNotification(int $userId, string $title, string $message, string $referenceType, int $referenceId): void
    {
        if ($userId <= 0) {
            return;
        }
        $recent = $this->db->table('notifications')
            ->where(['user_id' => $userId, 'title' => $title, 'reference_type' => $referenceType, 'reference_id' => $referenceId])
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
            ->get()->getRowArray();
        if (! $recent) {
            push_notification($userId, $title, $message, 'Warning', $referenceType, $referenceId, '/partner/dashboard');
        }
    }
}
