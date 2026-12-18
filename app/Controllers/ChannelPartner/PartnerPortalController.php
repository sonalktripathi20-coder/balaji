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
        $cmRow = $this->db->table('commissions co')
            ->select('co.*, cp.user_id as partner_user_id')
            ->join('channel_partners cp', 'cp.id = co.channel_partner_id')
            ->where('co.id', $id)->get()->getRowArray();
        if (! $cmRow) {
            return $this->jsonError('Commission record not found.', 404);
        }
        if ((int) ($cmRow['is_reversed'] ?? 0) === 1 && $action !== 'resolve_dispute') {
            return $this->jsonError("Commission {$cmRow['commission_code']} was reversed ({$cmRow['reversal_reason']}) and cannot be approved or paid.", 422);
        }

        if ($action === 'pay') {
            if ($cmRow['payout_status'] === 'Paid') {
                return $this->jsonError("Duplicate Payout Blocked: {$cmRow['commission_code']} is already Paid (Ref: {$cmRow['payment_reference']}).", 422);
            }
            if (($cmRow['dispute_status'] ?? 'None') === 'Open') {
                return $this->jsonError("Cannot release payout while an Open dispute exists on {$cmRow['commission_code']}. Resolve the dispute first.", 422);
            }
            $ref = trim((string) $this->request->getPost('payment_reference'));
            if ($ref === '') {
                $ref = 'UTR-' . date('YmdHis') . '-' . $id;
            }
            $dupRef = $this->db->table('commissions')->where('payment_reference', $ref)->where('id !=', $id)->get()->getRowArray();
            if ($dupRef) {
                return $this->jsonError("Duplicate Transaction Reference: UTR/Ref '{$ref}' is already used on {$dupRef['commission_code']}.", 422);
            }
            $this->db->table('commissions')->where('id', $id)->update([
                'approval_status'       => 'Approved',
                'approved_by'           => $cmRow['approved_by'] ?: $this->currentUserId(),
                'approved_at'           => $cmRow['approved_at'] ?: $now,
                'payout_status'         => 'Paid',
                'payout_request_status' => 'Approved',
                'paid_at'               => $now,
                'payment_reference'     => $ref,
                'updated_at'            => $now,
            ]);
            if (! empty($cmRow['partner_user_id'])) {
                push_notification((int) $cmRow['partner_user_id'], "Commission Paid: {$cmRow['commission_code']}", 'Payout of ' . format_inr($cmRow['net_payable']) . " released (UTR/Ref: {$ref}).", 'Success', 'commission', $id, '/partner/dashboard');
            }
            log_audit('PAYOUT', 'commissions', 'commission', $id, "Marked commission {$cmRow['commission_code']} Paid (Ref: {$ref})");
            return $this->jsonSuccess(['payment_reference' => $ref], "Commission {$cmRow['commission_code']} marked Paid (Ref: {$ref}).");
        }

        if ($action === 'reject') {
            $reason = trim((string) $this->request->getPost('notes')) ?: 'Rejected by Super Admin / Finance';
            $this->db->table('commissions')->where('id', $id)->update([
                'approval_status'       => 'Rejected',
                'payout_request_status' => 'Rejected',
                'notes'                 => trim((string) ($cmRow['notes'] ?? '') . " | {$reason}"),
                'updated_at'            => $now,
            ]);
            if (! empty($cmRow['partner_user_id'])) {
                push_notification((int) $cmRow['partner_user_id'], "Commission Rejected: {$cmRow['commission_code']}", "Commission {$cmRow['commission_code']} was rejected: {$reason}.", 'Danger', 'commission', $id, '/partner/dashboard');
            }
            log_audit('REJECT_COMMISSION', 'commissions', 'commission', $id, "Rejected commission {$cmRow['commission_code']}: {$reason}");
            return $this->jsonSuccess([], "Commission {$cmRow['commission_code']} rejected.");
        }

        if ($action === 'resolve_dispute') {
            $resolution = trim((string) $this->request->getPost('resolution'));
            $outcome    = $this->request->getPost('dispute_outcome') === 'Rejected' ? 'Rejected' : 'Resolved';
            if ($resolution === '') {
                return $this->jsonError('Dispute resolution notes are required.', 422);
            }
            $this->db->table('commissions')->where('id', $id)->update([
                'dispute_status'     => $outcome,
                'dispute_resolution' => $resolution,
                'updated_at'         => $now,
            ]);
            if (! empty($cmRow['partner_user_id'])) {
                push_notification((int) $cmRow['partner_user_id'], "Dispute {$outcome}: {$cmRow['commission_code']}", "Resolution: {$resolution}", $outcome === 'Resolved' ? 'Success' : 'Warning', 'commission', $id, '/partner/dashboard');
            }
            log_audit('RESOLVE_COMMISSION_DISPUTE', 'commissions', 'commission', $id, "Marked dispute on {$cmRow['commission_code']} as {$outcome}: {$resolution}");
            return $this->jsonSuccess([], "Dispute marked {$outcome}.");
        }

        $this->db->table('commissions')->where('id', $id)->update([
            'approval_status' => 'Approved',
            'approved_by'     => $this->currentUserId(),
            'approved_at'     => $now,
            'updated_at'      => $now,
        ]);
        if (! empty($cmRow['partner_user_id'])) {
            push_notification((int) $cmRow['partner_user_id'], "Commission Approved: {$cmRow['commission_code']}", 'Commission of ' . format_inr($cmRow['net_payable']) . ' has been approved and is eligible for payout request.', 'Info', 'commission', $id, '/partner/dashboard');
        }
        log_audit('APPROVE', 'commissions', 'commission', $id, "Approved commission {$cmRow['commission_code']}");
        return $this->jsonSuccess([], "Commission {$cmRow['commission_code']} approved.");
    }

    public function requestPayoutAjax(int $id)
    {
        $cm = $this->db->table('commissions')->where('id', $id)->get()->getRowArray();
        if (! $cm) {
            return $this->jsonError('Commission record not found.', 404);
        }
        if ($this->currentRole() === 'channel_partner' && (int) $cm['channel_partner_id'] !== (int) $this->getLinkedChannelPartnerId()) {
            return $this->jsonError('Access Denied: Commission belongs to another partner.', 403);
        }
        if ((int) ($cm['is_reversed'] ?? 0) === 1) {
            return $this->jsonError('Cannot request payout for a reversed commission.', 422);
        }
        if ($cm['payout_status'] === 'Paid') {
            return $this->jsonError('Payout has already been completed.', 422);
        }
        if ($cm['approval_status'] !== 'Approved') {
            return $this->jsonError('Commission must be Approved before requesting payout.', 422);
        }
        if (($cm['dispute_status'] ?? 'None') === 'Open') {
            return $this->jsonError('Cannot request payout while a dispute is Open.', 422);
        }
        if (($cm['payout_request_status'] ?? 'None') === 'Requested') {
            return $this->jsonError('Payout request is already pending with Finance.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('commissions')->where('id', $id)->update([
            'payout_request_status' => 'Requested',
            'payout_requested_at'   => $now,
            'updated_at'            => $now,
        ]);
        push_notification(1, "Payout Requested: {$cm['commission_code']}", 'Channel Partner requested payout release of ' . format_inr($cm['net_payable']) . '.', 'Info', 'commission', $id, '/partner/portal');
        log_audit('REQUEST_PAYOUT', 'commissions', 'commission', $id, "Requested payout for {$cm['commission_code']} (" . format_inr($cm['net_payable']) . ')');
        return $this->jsonSuccess([], "Payout request submitted for {$cm['commission_code']}.");
    }

    public function disputeCommissionAjax(int $id)
    {
        $cm = $this->db->table('commissions')->where('id', $id)->get()->getRowArray();
        if (! $cm) {
            return $this->jsonError('Commission record not found.', 404);
        }
        if ($this->currentRole() === 'channel_partner' && (int) $cm['channel_partner_id'] !== (int) $this->getLinkedChannelPartnerId()) {
            return $this->jsonError('Access Denied: Commission belongs to another partner.', 403);
        }
        $reason = trim((string) $this->request->getPost('dispute_reason'));
        if (mb_strlen($reason) < 5) {
            return $this->jsonError('Please enter a clear dispute reason (at least 5 characters).', 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('commissions')->where('id', $id)->update([
            'dispute_status' => 'Open',
            'dispute_reason' => $reason,
            'disputed_at'    => $now,
            'updated_at'     => $now,
        ]);
        push_notification(1, "Commission Dispute: {$cm['commission_code']}", "Partner raised dispute: {$reason}", 'Warning', 'commission', $id, '/partner/portal');
        log_audit('RAISE_COMMISSION_DISPUTE', 'commissions', 'commission', $id, "Dispute opened on {$cm['commission_code']}: {$reason}");
        return $this->jsonSuccess([], "Dispute submitted for {$cm['commission_code']}. Admin will review shortly.");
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
        $partnerId = $this->currentRole() === 'channel_partner'
            ? $this->getLinkedChannelPartnerId()
            : ($this->getLinkedChannelPartnerId() ?: (int) $this->request->getPost('partner_id'));
        if (! $partnerId) {
            return $this->jsonError('Channel partner profile not found.', 404);
        }
        try {
            $saved = safe_upload($this->request->getFile('kyc_file'), 'kyc', ['pdf', 'jpg', 'jpeg', 'png']);
            if (! $saved) {
                return $this->jsonError('Please choose a valid file (PDF, JPG, PNG).', 422);
            }
            $now        = date('Y-m-d H:i:s');
            $expiryDate = trim((string) $this->request->getPost('expiry_date')) ?: null;
            $this->db->table('kyc_documents')->insert([
                'entity_type'         => 'channel_partner',
                'entity_id'           => $partnerId,
                'document_type_id'    => (int) $this->request->getPost('document_type_id') ?: null,
                'document_number'     => trim((string) $this->request->getPost('document_number')),
                'file_name'           => $saved['file_name'],
                'file_path'           => $saved['file_path'],
                'verification_status' => 'Pending',
                'expiry_date'         => $expiryDate,
                'remarks'             => trim((string) $this->request->getPost('remarks')) ?: null,
                'uploaded_by'         => $this->currentUserId(),
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
            // Reset rejected partner KYC back to Pending review on fresh document upload
            $this->db->table('channel_partners')
                ->where(['id' => $partnerId, 'kyc_status' => 'Rejected'])
                ->update(['kyc_status' => 'Pending', 'updated_at' => $now]);

            log_audit('UPLOAD_PARTNER_KYC', 'kyc', 'channel_partner', $partnerId, "Uploaded partner KYC document {$saved['file_name']}");
            return $this->jsonSuccess([], 'KYC document uploaded for Operations verification.');
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }

    public function uploadAgreementAjax()
    {
        $partnerId = $this->currentRole() === 'channel_partner'
            ? $this->getLinkedChannelPartnerId()
            : ($this->getLinkedChannelPartnerId() ?: (int) $this->request->getPost('partner_id'));
        if (! $partnerId) {
            return $this->jsonError('Channel partner profile not found.', 404);
        }
        try {
            $cp = $this->db->table('channel_partners')->where('id', $partnerId)->get()->getRowArray();
            if (! $cp) {
                return $this->jsonError('Partner record not found.', 404);
            }
            $startDate  = trim((string) $this->request->getPost('agreement_start_date')) ?: date('Y-m-d');
            $expiryDate = trim((string) $this->request->getPost('agreement_expiry_date'));
            if ($expiryDate !== '' && strtotime($expiryDate) <= strtotime($startDate)) {
                return $this->jsonError('Agreement expiry date must be after start date.', 422);
            }
            $saved = safe_upload($this->request->getFile('agreement_file'), 'agreements', ['pdf', 'jpg', 'jpeg', 'png']);
            if (! $saved) {
                return $this->jsonError('Please upload a valid signed Partner Agreement file (PDF, JPG, PNG).', 422);
            }
            $status = 'Active';
            if ($expiryDate !== '') {
                $daysLeft = (int) floor((strtotime($expiryDate) - strtotime(date('Y-m-d'))) / 86400);
                if ($daysLeft < 0) {
                    $status = 'Expired';
                } elseif ($daysLeft <= 30) {
                    $status = 'Expiring Soon';
                }
            }
            $code = $cp['agreement_code'] ?: ('CPA-' . $cp['partner_code']);
            $this->db->table('channel_partners')->where('id', $partnerId)->update([
                'agreement_code'        => $code,
                'agreement_file_path'   => $saved['file_path'],
                'agreement_status'      => $status,
                'agreement_start_date'  => $startDate,
                'agreement_expiry_date' => $expiryDate ?: null,
                'updated_at'            => date('Y-m-d H:i:s'),
            ]);
            log_audit('UPLOAD_PARTNER_AGREEMENT', 'channel_partners', 'channel_partner', $partnerId, "Uploaded Partner Agreement {$code} ({$status})");
            return $this->jsonSuccess(['agreement_file_path' => $saved['file_path'], 'agreement_status' => $status], "Partner Agreement {$code} uploaded ({$status}).");
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }
}
