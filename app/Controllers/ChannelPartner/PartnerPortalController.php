<?php

namespace App\Controllers\ChannelPartner;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

class PartnerPortalController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        $role = $this->currentRole();
        $partnerId = $this->getLinkedChannelPartnerId();

        $partners = is_super_admin()
            ? $db->table('channel_partners')->orderBy('id', 'DESC')->get()->getResultArray()
            : $db->table('channel_partners')->where('id', $partnerId ?? 0)->get()->getResultArray();

        $commBuilder = $db->table('commissions co')
            ->select('co.*, cp.company_name, cp.partner_code, d.deal_code, p.property_code')
            ->join('channel_partners cp', 'cp.id = co.channel_partner_id')
            ->join('deals d', 'd.id = co.deal_id')
            ->join('properties p', 'p.id = co.property_id');
        if ($role === 'channel_partner') {
            $commBuilder->where('co.channel_partner_id', $partnerId ?? 0);
        }

        return $this->renderView('channel_partner/portal', [
            'pageTitle'    => 'Channel Partners & Commissions',
            'pageSubtitle' => 'Partner onboarding, referral tracking, commission calculation & payout statements',
            'partners'     => $partners,
            'commissions'  => $commBuilder->orderBy('co.id', 'DESC')->get()->getResultArray(),
            'properties'   => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'serviceTypes' => $db->table('service_types')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function savePartnerAjax()
    {
        if (! is_super_admin()) {
            return $this->jsonError('Only Super Admin can register or modify channel partners.', 403);
        }
        $company = trim((string) $this->request->getPost('company_name'));
        $contact = trim((string) $this->request->getPost('contact_name'));
        $email   = strtolower(trim((string) $this->request->getPost('email')));
        $mobile  = trim((string) $this->request->getPost('mobile'));
        if ($company === '' || $contact === '' || $email === '') {
            return $this->jsonError('Company name, contact name and email are required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $code = generate_code('CP', 'channel_partners', 'partner_code', 3);
        $refCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $company), 0, 5)) . '-' . rand(100, 999);

        $this->db->table('channel_partners')->insert([
            'partner_code'            => $code,
            'referral_code'           => $refCode,
            'company_name'            => $company,
            'contact_name'            => $contact,
            'mobile'                  => $mobile,
            'email'                   => $email,
            'city'                    => trim((string) $this->request->getPost('city')),
            'pan_number'              => strtoupper(trim((string) $this->request->getPost('pan_number'))),
            'kyc_status'              => 'Pending',
            'commission_rate_percent' => (float) ($this->request->getPost('commission_rate_percent') ?: get_setting('default_partner_share_percent', 1.5)),
            'is_active'               => 1,
            'created_at'              => $now,
            'updated_at'              => $now,
        ]);
        $id = (int) $this->db->insertID();
        log_audit('CREATE', 'channel_partners', 'channel_partner', $id, "Registered partner {$code} ({$company})");
        return $this->jsonSuccess(['id' => $id], "Channel Partner {$code} registered (Referral Code: {$refCode}).");
    }

    public function approveCommissionAjax(int $id)
    {
        if (! has_permission('channel_partners.approve_commission')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $action = (string) $this->request->getPost('action');
        $now    = date('Y-m-d H:i:s');
        if ($action === 'pay') {
            $ref = trim((string) $this->request->getPost('payment_reference')) ?: ('UTR-' . date('YmdHis'));
            $this->db->table('commissions')->where('id', $id)->update([
                'approval_status'   => 'Approved',
                'payout_status'     => 'Paid',
                'paid_at'           => $now,
                'payment_reference' => $ref,
                'updated_at'        => $now,
            ]);
            log_audit('PAYOUT', 'commissions', 'commission', $id, "Marked commission #{$id} Paid ({$ref})");
            return $this->jsonSuccess([], 'Commission marked Paid.');
        }

        $this->db->table('commissions')->where('id', $id)->update([
            'approval_status' => 'Approved',
            'approved_by'     => $this->currentUserId(),
            'approved_at'     => $now,
            'updated_at'      => $now,
        ]);
        log_audit('APPROVE', 'commissions', 'commission', $id, "Approved commission #{$id}");
        return $this->jsonSuccess([], 'Commission approved.');
    }

    public function statementPdf(int $id)
    {
        $cm = $this->db->table('commissions co')
            ->select('co.*, cp.company_name, cp.partner_code, cp.pan_number, d.deal_code, p.property_code, p.title as property_title')
            ->join('channel_partners cp', 'cp.id = co.channel_partner_id')
            ->join('deals d', 'd.id = co.deal_id')
            ->join('properties p', 'p.id = co.property_id')
            ->where('co.id', $id)->get()->getRowArray();

        if (! $cm) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Commission record not found');
        }
        if ($this->currentRole() === 'channel_partner' && (int) $cm['channel_partner_id'] !== (int) $this->getLinkedChannelPartnerId()) {
            return $this->denyAccess('Access denied to another partner statement.');
        }
        $html = view('pdf/commission_statement', ['cm' => $cm, 'companyName' => get_setting('company_name', 'Balaji Realty')]);
        return (new ExportService())->streamPdf($html, $cm['commission_code'] . '.pdf');
    }

    public function uploadKycAjax()
    {
        $partnerId = $this->getLinkedChannelPartnerId() ?: (int) $this->request->getPost('partner_id');
        if (! $partnerId) {
            return $this->jsonError('Channel partner profile not found.', 404);
        }
        try {
            $saved = safe_upload($this->request->getFile('kyc_file'), 'kyc', ['pdf', 'jpg', 'jpeg', 'png']);
            if (! $saved) {
                return $this->jsonError('Please choose a valid file.', 422);
            }
            $now = date('Y-m-d H:i:s');
            $this->db->table('kyc_documents')->insert([
                'entity_type'         => 'channel_partner',
                'entity_id'           => $partnerId,
                'document_type_id'    => (int) $this->request->getPost('document_type_id') ?: null,
                'document_number'     => trim((string) $this->request->getPost('document_number')),
                'file_name'           => $saved['file_name'],
                'file_path'           => $saved['file_path'],
                'verification_status' => 'Pending',
                'uploaded_by'         => $this->currentUserId(),
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
            return $this->jsonSuccess([], 'KYC document uploaded for Operations verification.');
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }
}
