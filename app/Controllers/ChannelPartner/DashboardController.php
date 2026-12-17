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

        $referrals = $partnerId ? $db->table('referrals r')
            ->select('r.*, l.lead_code, l.customer_name, l.mobile, l.status as lead_status, s.name as stage_name, p.property_code, p.title as property_title')
            ->join('leads l', 'l.id = r.lead_id', 'left')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('properties p', 'p.id = r.property_id', 'left')
            ->where('r.channel_partner_id', $partnerId)
            ->orderBy('r.id', 'DESC')->get()->getResultArray() : [];

        $deals = $partnerId ? $db->table('deals d')
            ->select('d.*, p.property_code, p.title as property_title, c.full_name as customer_name, c.mobile as customer_mobile')
            ->join('properties p', 'p.id = d.property_id')
            ->join('customers c', 'c.id = d.customer_id')
            ->where('d.channel_partner_id', $partnerId)
            ->orderBy('d.id', 'DESC')->get()->getResultArray() : [];

        $commissions = $partnerId ? $db->table('commissions co')
            ->select('co.*, d.deal_code, d.deal_type, p.property_code, p.title as property_title')
            ->join('deals d', 'd.id = co.deal_id')
            ->join('properties p', 'p.id = co.property_id')
            ->where('co.channel_partner_id', $partnerId)
            ->orderBy('co.id', 'DESC')->get()->getResultArray() : [];

        $paidTotal       = 0;
        $pendingTotal    = 0;
        $successfulDeals = 0;
        $lostDeals       = 0;
        foreach ($commissions as $cm) {
            if ($cm['payout_status'] === 'Paid') {
                $paidTotal += (float) $cm['net_payable'];
            } else {
                $pendingTotal += (float) $cm['net_payable'];
            }
        }
        foreach ($deals as $dl) {
            if (in_array($dl['stage'], ['Deal Successful', 'Successful'], true)) {
                $successfulDeals++;
            } elseif (in_array($dl['stage'], ['Deal Unsuccessful', 'Unsuccessful'], true)) {
                $lostDeals++;
            }
        }

        $notifications = $db->table('notifications')->where('user_id', $uid)->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();
        $commRules     = $db->table('commission_rules')->where('is_active', 1)->get()->getResultArray();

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

        $activeLeadsCount = count(array_filter($referrals, fn($r) => ($r['lead_status'] ?? 'Active') === 'Active'));

        return $this->renderView('channel_partner/dashboard', [
            'pageTitle'       => 'Channel Partner Network Workspace',
            'pageSubtitle'    => 'Your referrals, associated customers & properties, deal status, KYC & commission ledger',
            'partner'         => $partner,
            'kycDocs'         => $kycDocs,
            'docTypes'        => $db->table('document_types')->where('is_active', 1)->get()->getResultArray(),
            'referrals'       => $referrals,
            'activeLeadsCount'=> $activeLeadsCount,
            'deals'           => $deals,
            'myCustomers'     => $myCustomers,
            'associatedProps' => $associatedProps,
            'commissions'     => $commissions,
            'paidTotal'       => $paidTotal,
            'pendingTotal'    => $pendingTotal,
            'successfulDeals' => $successfulDeals,
            'lostDeals'       => $lostDeals,
            'notifications'   => $notifications,
            'commRules'       => $commRules,
            'properties'      => $db->table('properties')->select('id, property_code, title')->where(['status' => 'Available', 'deleted_at' => null])->get()->getResultArray(),
            'serviceTypes'    => $db->table('service_types')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }
}
