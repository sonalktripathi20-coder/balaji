<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

class DashboardController extends BaseController
{
    public function index()
    {
        $db    = $this->db;
        $today = date('Y-m-d');

        $pendingCustKyc       = $db->table('customers')->whereIn('kyc_status', ['Pending', 'Submitted', 'Rejected'])->where('deleted_at', null)->countAllResults();
        $pendingPartnerKyc    = $db->table('channel_partners')->whereIn('kyc_status', ['Pending', 'Rejected'])->countAllResults();
        $pendingStaffKyc      = $db->table('staff_profiles')->where('kyc_status !=', 'Verified')->countAllResults();
        $expiringAgreements   = $db->table('agreements')->where('end_date !=', null)->where('end_date <=', date('Y-m-d', strtotime('+60 days')))->whereIn('status', ['Active', 'Expiring Soon'])->countAllResults();
        $overdueInvoices      = $db->table('invoices')->whereIn('status', ['Overdue', 'Pending', 'Partially Paid'])->countAllResults();
        $pendingPropDocs      = $db->table('property_documents')->where('status', 'Pending')->countAllResults();
        $scheduledInspections = $db->table('property_inspections')->whereIn('status', ['Scheduled', 'In Progress'])->countAllResults();
        $openMaintenance      = $db->table('maintenance_requests')->whereIn('status', ['Open', 'Assigned', 'In Progress'])->countAllResults();
        $pendingPropUpdates   = $db->table('properties')->where('deleted_at', null)->whereIn('status', ['Reserved', 'Under Maintenance'])->countAllResults();

        $kycQueue = $db->table('customers c')
            ->select('c.*, (SELECT kd.file_path FROM kyc_documents kd WHERE kd.entity_type="customer" AND kd.entity_id=c.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_path, (SELECT kd.expiry_date FROM kyc_documents kd WHERE kd.entity_type="customer" AND kd.entity_id=c.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_expiry, (SELECT kd.rejection_reason FROM kyc_documents kd WHERE kd.entity_type="customer" AND kd.entity_id=c.id ORDER BY kd.id DESC LIMIT 1) as latest_rejection_reason')
            ->where('c.deleted_at', null)
            ->orderBy("FIELD(c.kyc_status, 'Submitted', 'Pending', 'Rejected', 'Verified')", '', false)
            ->orderBy('c.id', 'DESC')->limit(8)->get()->getResultArray();

        $partnerKycQueue = $db->table('channel_partners cp')
            ->select('cp.*, (SELECT kd.file_path FROM kyc_documents kd WHERE kd.entity_type="channel_partner" AND kd.entity_id=cp.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_path, (SELECT kd.expiry_date FROM kyc_documents kd WHERE kd.entity_type="channel_partner" AND kd.entity_id=cp.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_expiry, (SELECT kd.rejection_reason FROM kyc_documents kd WHERE kd.entity_type="channel_partner" AND kd.entity_id=cp.id ORDER BY kd.id DESC LIMIT 1) as latest_rejection_reason')
            ->orderBy("FIELD(cp.kyc_status, 'Pending', 'Rejected', 'Verified')", '', false)
            ->orderBy('cp.id', 'DESC')->limit(6)->get()->getResultArray();

        $staffKycQueue = $db->table('staff_profiles sp')
            ->select('sp.*, u.full_name, u.email, (SELECT kd.file_path FROM kyc_documents kd WHERE kd.entity_type="staff" AND kd.entity_id=sp.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_path, (SELECT kd.expiry_date FROM kyc_documents kd WHERE kd.entity_type="staff" AND kd.entity_id=sp.id ORDER BY kd.id DESC LIMIT 1) as latest_doc_expiry')
            ->join('users u', 'u.id = sp.user_id')
            ->orderBy('sp.id', 'ASC')->limit(8)->get()->getResultArray();

        $propDocsQueue = $db->table('property_documents pd')
            ->select('pd.*, p.property_code, p.owner_id, p.ownership_verified, dt.name as doc_type_name')
            ->join('properties p', 'p.id = pd.property_id')
            ->join('document_types dt', 'dt.id = pd.document_type_id', 'left')
            ->orderBy("FIELD(pd.status, 'Pending', 'Rejected', 'Verified', 'Expired')", '', false)
            ->orderBy('pd.id', 'DESC')->limit(8)->get()->getResultArray();

        $properties = $db->table('properties p')
            ->select('p.id, p.property_code, p.title, p.status, p.owner_id, p.ownership_verified, l.name as location_name, (SELECT COUNT(*) FROM property_documents pd WHERE pd.property_id=p.id AND pd.status="Verified") as verified_doc_count')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->where('p.deleted_at', null)->orderBy('p.id', 'DESC')->limit(8)->get()->getResultArray();

        $invoices = $db->table('invoices i')
            ->select('i.*, c.full_name as customer_name')
            ->join('customers c', 'c.id = i.customer_id')
            ->whereIn('i.status', ['Overdue', 'Pending', 'Partially Paid'])
            ->orderBy('i.due_date', 'ASC')->limit(6)->get()->getResultArray();

        $possessions = $db->table('possession_forms pf')
            ->select('pf.*, p.property_code, c.full_name as customer_name, ap.full_name as approver_name')
            ->join('properties p', 'p.id = pf.property_id')
            ->join('customers c', 'c.id = pf.customer_id', 'left')
            ->join('users ap', 'ap.id = pf.approved_by', 'left')
            ->orderBy('pf.id', 'DESC')->limit(6)->get()->getResultArray();

        // Collect KYC / Property Doc Expiry Alerts (<= 30 days)
        $expiringCompliance = [];
        $expKycs = $db->table('kyc_documents')
            ->where('expiry_date !=', null)
            ->where('expiry_date <=', date('Y-m-d', strtotime('+30 days')))
            ->where('verification_status !=', 'Rejected')
            ->get()->getResultArray();
        foreach ($expKycs as $ek) {
            $daysLeft = (int) floor((strtotime($ek['expiry_date']) - strtotime($today)) / 86400);
            $expiringCompliance[] = [
                'label' => strtoupper($ek['entity_type']) . " KYC #{$ek['entity_id']}",
                'title' => $ek['file_name'] . ($daysLeft < 0 ? ' (Expired)' : " (Expires in {$daysLeft}d)"),
                'date'  => $ek['expiry_date'],
                'badge' => $daysLeft < 0 ? 'danger' : 'warning',
            ];
            $this->ensureOpsAlert($this->currentUserId(), 'KYC Expiry Alert', ucfirst($ek['entity_type']) . " KYC #{$ek['entity_id']} ({$ek['file_name']}) expiry date: {$ek['expiry_date']}.", 'kyc_document', (int) $ek['id']);
        }

        $customers  = $db->table('customers')->select('id, customer_code, full_name')->where('deleted_at', null)->get()->getResultArray();
        $checklists = $db->table('possession_checklists')->where('is_active', 1)->get()->getResultArray();
        $docTypes   = $db->table('document_types')->where('is_active', 1)->get()->getResultArray();

        return $this->renderView('operations/dashboard', [
            'pageTitle'          => 'Operations Execution & Verification Hub',
            'pageSubtitle'       => 'KYC verification, property documents, billing, agreements, inspections, maintenance & handover',
            'counts'             => compact('pendingCustKyc', 'pendingPartnerKyc', 'pendingStaffKyc', 'expiringAgreements', 'overdueInvoices', 'pendingPropDocs', 'scheduledInspections', 'openMaintenance', 'pendingPropUpdates'),
            'kycQueue'           => $kycQueue,
            'partnerKycQueue'    => $partnerKycQueue,
            'staffKycQueue'      => $staffKycQueue,
            'propDocsQueue'      => $propDocsQueue,
            'properties'         => $properties,
            'invoices'           => $invoices,
            'possessions'        => $possessions,
            'customers'          => $customers,
            'checklists'         => $checklists,
            'docTypes'           => $docTypes,
            'expiringCompliance' => $expiringCompliance,
        ]);
    }

    public function verifyPartnerKycAjax(int $id)
    {
        $status          = $this->request->getPost('kyc_status') === 'Rejected' ? 'Rejected' : 'Verified';
        $remarks         = trim((string) $this->request->getPost('remarks'));
        $rejectionReason = trim((string) $this->request->getPost('rejection_reason'));
        if ($status === 'Rejected' && $rejectionReason === '' && $remarks === '') {
            return $this->jsonError('Please specify a rejection reason or remarks when rejecting Partner KYC.', 422);
        }
        if ($status === 'Rejected' && $rejectionReason === '') {
            $rejectionReason = $remarks;
        }
        $latestDoc = $this->db->table('kyc_documents')
            ->where(['entity_type' => 'channel_partner', 'entity_id' => $id])
            ->orderBy('id', 'DESC')->get()->getRowArray();
        if ($latestDoc && (int) ($latestDoc['uploaded_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot verify or reject a Partner KYC document you uploaded yourself.', 403);
        }
        $now = date('Y-m-d H:i:s');
        $cp  = $this->db->table('channel_partners')->where('id', $id)->get()->getRowArray();
        if (! $cp) {
            return $this->jsonError('Channel partner not found.', 404);
        }
        $this->db->table('channel_partners')->where('id', $id)->update(['kyc_status' => $status, 'updated_at' => $now]);
        $this->db->table('kyc_documents')->where(['entity_type' => 'channel_partner', 'entity_id' => $id])->update([
            'verification_status' => $status,
            'remarks'             => $remarks ?: null,
            'rejection_reason'    => $status === 'Rejected' ? $rejectionReason : null,
            'verified_by'         => $this->currentUserId(),
            'verified_at'         => $now,
            'updated_at'          => $now,
        ]);
        if (! empty($cp['user_id'])) {
            $msg = $status === 'Rejected'
                ? "Your Partner KYC was rejected: {$rejectionReason}. Please upload corrected documents."
                : 'Your Channel Partner KYC has been verified successfully.';
            push_notification((int) $cp['user_id'], "Partner KYC {$status}", $msg, $status === 'Rejected' ? 'Danger' : 'Success', 'channel_partner', $id, '/partner/dashboard');
        }
        log_audit('VERIFY_PARTNER_KYC', 'operations', 'channel_partner', $id, "Marked partner #{$id} KYC as {$status}. " . ($status === 'Rejected' ? $rejectionReason : $remarks));
        return $this->jsonSuccess([], "Partner KYC marked {$status}.");
    }

    public function uploadStaffKycAjax(int $staffProfileId)
    {
        $sp = $this->db->table('staff_profiles')->where('id', $staffProfileId)->get()->getRowArray();
        if (! $sp) {
            return $this->jsonError('Staff profile not found.', 404);
        }
        try {
            $docTypeId = (int) $this->request->getPost('document_type_id') ?: null;
            $docNumber = trim((string) $this->request->getPost('document_number'));
            $expiry    = trim((string) $this->request->getPost('expiry_date')) ?: null;
            if ($docNumber !== '') {
                $dup = $this->db->table('kyc_documents')
                    ->where(['entity_type' => 'staff', 'entity_id' => $staffProfileId, 'document_number' => $docNumber])
                    ->whereIn('verification_status', ['Pending', 'Verified'])
                    ->get()->getRowArray();
                if ($dup) {
                    return $this->jsonError("Duplicate Staff KYC Document Blocked: {$docNumber} already submitted.", 422);
                }
            }
            $saved = safe_upload($this->request->getFile('kyc_file'), 'kyc', ['pdf', 'jpg', 'jpeg', 'png']);
            if (! $saved) {
                return $this->jsonError('Please choose a valid Staff KYC file (PDF, JPG, PNG).', 422);
            }
            $now = date('Y-m-d H:i:s');
            $this->db->table('kyc_documents')->insert([
                'entity_type'         => 'staff',
                'entity_id'           => $staffProfileId,
                'document_type_id'    => $docTypeId,
                'document_number'     => $docNumber,
                'file_name'           => $saved['file_name'],
                'file_path'           => $saved['file_path'],
                'verification_status' => 'Pending',
                'expiry_date'         => $expiry,
                'uploaded_by'         => $this->currentUserId(),
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
            $this->db->table('staff_profiles')->where('id', $staffProfileId)->update(['kyc_status' => 'Submitted', 'kyc_remarks' => null, 'updated_at' => $now]);
            log_audit('UPLOAD_STAFF_KYC', 'operations', 'staff_profile', $staffProfileId, "Uploaded staff KYC document {$saved['file_name']}");
            return $this->jsonSuccess([], 'Staff KYC document uploaded for verification.');
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }

    public function verifyStaffKycAjax(int $id)
    {
        $sp = $this->db->table('staff_profiles')->where('id', $id)->get()->getRowArray();
        if (! $sp) {
            return $this->jsonError('Staff profile not found.', 404);
        }
        $status  = $this->request->getPost('kyc_status') === 'Rejected' ? 'Rejected' : 'Verified';
        $remarks = trim((string) ($this->request->getPost('rejection_reason') ?? $this->request->getPost('remarks') ?? ''));
        if ($status === 'Rejected' && $remarks === '') {
            return $this->jsonError('Mandatory rejection reason is required when rejecting Staff KYC.', 422);
        }
        if ((int) ($sp['user_id'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot verify your own Staff KYC.', 403);
        }
        $latestDoc = $this->db->table('kyc_documents')->where(['entity_type' => 'staff', 'entity_id' => $id])->orderBy('id', 'DESC')->get()->getRowArray();
        if ($latestDoc && (int) ($latestDoc['uploaded_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot verify a Staff KYC document you uploaded yourself.', 403);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('staff_profiles')->where('id', $id)->update([
            'kyc_status'      => $status,
            'kyc_verified_by' => $this->currentUserId(),
            'kyc_remarks'     => $remarks ?: null,
            'kyc_verified_at' => $now,
            'updated_at'      => $now,
        ]);
        $this->db->table('kyc_documents')->where(['entity_type' => 'staff', 'entity_id' => $id])->update([
            'verification_status' => $status,
            'remarks'             => $remarks ?: null,
            'rejection_reason'    => $status === 'Rejected' ? $remarks : null,
            'verified_by'         => $this->currentUserId(),
            'verified_at'         => $now,
            'updated_at'          => $now,
        ]);
        if (! empty($sp['user_id'])) {
            push_notification((int) $sp['user_id'], "Staff KYC {$status}", $status === 'Rejected' ? "Rejected: {$remarks}" : 'Your Staff KYC has been verified.', $status === 'Rejected' ? 'Danger' : 'Success', 'staff_profile', $id, '/staff/dashboard');
        }
        log_audit('VERIFY_STAFF_KYC', 'operations', 'staff_profile', $id, "Marked staff #{$id} KYC as {$status}" . ($remarks ? ": {$remarks}" : ''));
        return $this->jsonSuccess([], "Staff KYC marked {$status}.");
    }

    public function verifyPropertyDocAjax(int $id)
    {
        $doc = $this->db->table('property_documents')->where('id', $id)->get()->getRowArray();
        if (! $doc) {
            return $this->jsonError('Property document not found.', 404);
        }
        $status  = $this->request->getPost('status') === 'Rejected' ? 'Rejected' : 'Verified';
        $remarks = trim((string) ($this->request->getPost('rejection_reason') ?? $this->request->getPost('remarks') ?? ''));
        if ($status === 'Rejected' && $remarks === '') {
            return $this->jsonError('Mandatory rejection remarks are required when rejecting a property document.', 422);
        }
        if ((int) ($doc['uploaded_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot verify/reject a property document you uploaded yourself.', 403);
        }
        $this->db->table('property_documents')->where('id', $id)->update([
            'status'               => $status,
            'verification_remarks' => $remarks ?: null,
            'verified_by'          => $this->currentUserId(),
            'verified_at'          => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);
        log_audit('VERIFY_DOC', 'operations', 'property_document', $id, "Marked property document #{$id} (v{$doc['version']}) as {$status}" . ($remarks ? ": {$remarks}" : ''));
        return $this->jsonSuccess([], "Document marked {$status}.");
    }

    public function verifyPropertyOwnershipAjax(int $id)
    {
        $prop = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
        if (! $prop) {
            return $this->jsonError('Property not found.', 404);
        }
        if (empty($prop['owner_id'])) {
            return $this->jsonError('Cannot verify ownership: No property owner is linked to ' . $prop['property_code'] . '.', 422);
        }
        $verifiedDocs = $this->db->table('property_documents')->where(['property_id' => $id, 'status' => 'Verified'])->get()->getResultArray();
        if (empty($verifiedDocs)) {
            return $this->jsonError('Property document checklist incomplete: At least one verified property/ownership document is required.', 422);
        }
        $onlyUploadedByMe = true;
        foreach ($verifiedDocs as $vd) {
            if ((int) ($vd['uploaded_by'] ?? 0) !== $this->currentUserId()) {
                $onlyUploadedByMe = false;
                break;
            }
        }
        if ($onlyUploadedByMe && count($verifiedDocs) === 1 && (int) ($prop['created_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: Ownership cannot be self-certified by the sole document uploader.', 403);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('properties')->where('id', $id)->update([
            'ownership_verified'    => 1,
            'ownership_verified_by' => $this->currentUserId(),
            'ownership_verified_at' => $now,
            'updated_at'            => $now,
        ]);
        log_audit('VERIFY_PROPERTY_OWNERSHIP', 'operations', 'property', $id, "Verified ownership & document checklist for {$prop['property_code']}");
        return $this->jsonSuccess([], "Ownership verified for {$prop['property_code']}.");
    }

    public function updatePropertyStatusAjax(int $id)
    {
        $prop = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
        if (! $prop) {
            return $this->jsonError('Property not found.', 404);
        }
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['Available', 'Reserved', 'Rented', 'Sold', 'Under Maintenance', 'Inactive'], true)) {
            return $this->jsonError('Invalid property status.', 422);
        }
        if ($status === 'Available') {
            $activeAgr = $this->db->table('agreements')->where(['property_id' => $id])->whereIn('status', ['Active', 'Expiring Soon'])->get()->getRowArray();
            if ($activeAgr) {
                return $this->jsonError("Status Conflict: Cannot mark {$prop['property_code']} Available while agreement {$activeAgr['agreement_code']} is active.", 422);
            }
        }
        $oldStatus = $prop['status'];
        $this->db->table('properties')->where('id', $id)->update([
            'status'     => $status,
            'is_active'  => $status === 'Inactive' ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        log_audit('PROPERTY_STATUS', 'operations', 'property', $id, "Operations changed {$prop['property_code']} status from {$oldStatus} to {$status}");
        return $this->jsonSuccess([], "Property status updated from {$oldStatus} to {$status}.");
    }

    public function savePossessionAjax()
    {
        $propertyId = (int) $this->request->getPost('property_id');
        if (! $propertyId) {
            return $this->jsonError('Property is required.', 422);
        }
        $prop = $this->db->table('properties')->where('id', $propertyId)->get()->getRowArray();
        if (! $prop) {
            return $this->jsonError('Property not found.', 404);
        }
        $customerId = (int) $this->request->getPost('customer_id') ?: null;
        $status     = $this->request->getPost('status') === 'Draft' ? 'Draft' : 'Completed';

        // 1. Payment clearance check against property or customer
        $invQ = $this->db->table('invoices')->whereIn('status', ['Overdue', 'Pending', 'Partially Paid'])->where('balance_amount >', 0);
        if ($customerId) {
            $invQ->groupStart()->where('property_id', $propertyId)->orWhere('customer_id', $customerId)->groupEnd();
        } else {
            $invQ->where('property_id', $propertyId);
        }
        $unpaidInv = $invQ->get()->getRowArray();

        // 2. Agreement or closed deal verification
        $validAgreement = $this->db->table('agreements')->where('property_id', $propertyId)->whereIn('status', ['Active', 'Expiring Soon'])->get()->getRowArray();
        $validDeal      = $this->db->table('deals')->where('property_id', $propertyId)->whereIn('stage', ['Successful', 'Deal Successful'])->get()->getRowArray();

        // 3. Property inspection clearance
        $completedInsp  = $this->db->table('property_inspections')->where(['property_id' => $propertyId, 'status' => 'Completed'])->orderBy('id', 'DESC')->get()->getRowArray();

        if ($status === 'Completed') {
            if ($unpaidInv) {
                return $this->jsonError("Handover Blocked: Outstanding balance of " . format_inr($unpaidInv['balance_amount']) . " on invoice {$unpaidInv['invoice_number']}. Clear payments before completing handover.", 422);
            }
            if (! $validAgreement && ! $validDeal) {
                return $this->jsonError("Handover Blocked: No Active Agreement or Closed Successful Deal found for {$prop['property_code']}.", 422);
            }
            if (! $completedInsp) {
                return $this->jsonError("Handover Blocked: Property inspection must be marked Completed before possession handover.", 422);
            }
        }

        $now        = date('Y-m-d H:i:s');
        $code       = generate_code('POS-' . date('Y'), 'possession_forms');
        $utilityOk  = (int) $this->request->getPost('utility_docs_verified') === 1 ? 1 : 0;
        $signedCust = (int) ($this->request->getPost('signed_by_customer') ?? 1) ? 1 : 0;
        $ackNotes   = trim((string) $this->request->getPost('customer_acknowledgement_notes')) ?: null;

        $this->db->table('possession_forms')->insert([
            'form_code'                     => $code,
            'property_id'                   => $propertyId,
            'deal_id'                       => $validDeal ? (int) $validDeal['id'] : null,
            'agreement_id'                  => $validAgreement ? (int) $validAgreement['id'] : null,
            'customer_id'                   => $customerId,
            'checklist_id'                  => (int) $this->request->getPost('checklist_id') ?: null,
            'handover_date'                 => $this->request->getPost('handover_date') ?: date('Y-m-d'),
            'meter_reading_electric'        => trim((string) $this->request->getPost('meter_reading_electric')),
            'meter_reading_water'           => trim((string) $this->request->getPost('meter_reading_water')),
            'keys_handed_over'              => (int) ($this->request->getPost('keys_handed_over') ?: 2),
            'access_cards_count'            => (int) ($this->request->getPost('access_cards_count') ?: 2),
            'payment_clearance_verified'    => $unpaidInv ? 0 : 1,
            'agreement_verified'            => ($validAgreement || $validDeal) ? 1 : 0,
            'inspection_clearance_verified' => $completedInsp ? 1 : 0,
            'utility_docs_verified'         => $utilityOk,
            'remarks'                       => trim((string) $this->request->getPost('remarks')),
            'status'                        => $status,
            'signed_by_customer'            => $signedCust,
            'customer_acknowledgement_notes'=> $ackNotes,
            'acknowledged_at'               => $signedCust ? $now : null,
            'created_by'                    => $this->currentUserId(),
            'created_at'                    => $now,
            'updated_at'                    => $now,
        ]);
        $id = (int) $this->db->insertID();
        log_audit('CREATE_HANDOVER', 'operations', 'possession_form', $id, "Created Possession Handover {$code} ({$status}) for {$prop['property_code']}");
        return $this->jsonSuccess(['id' => $id, 'form_code' => $code], "Possession Form {$code} saved ({$status}).", 201);
    }

    public function approvePossessionAjax(int $id)
    {
        $pf = $this->db->table('possession_forms')->where('id', $id)->get()->getRowArray();
        if (! $pf) {
            return $this->jsonError('Possession form not found.', 404);
        }
        if ((int) ($pf['created_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: Handover form must be verified/approved by a different user than the creator.', 403);
        }
        if (! empty($pf['approved_by'])) {
            return $this->jsonError("Possession form {$pf['form_code']} is already approved.", 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('possession_forms')->where('id', $id)->update([
            'status'      => 'Completed',
            'approved_by' => $this->currentUserId(),
            'approved_at' => $now,
            'updated_at'  => $now,
        ]);
        log_audit('APPROVE_HANDOVER', 'operations', 'possession_form', $id, "Checker approved Handover Certificate {$pf['form_code']}");
        return $this->jsonSuccess([], "Handover {$pf['form_code']} checker-approved.");
    }

    public function handoverCertificatePdf(int $id)
    {
        $pf = $this->db->table('possession_forms pf')
            ->select('pf.*, p.property_code, p.title as property_title, c.full_name as customer_name, c.mobile as customer_mobile, u.full_name as created_by_name, ap.full_name as approved_by_name')
            ->join('properties p', 'p.id = pf.property_id')
            ->join('customers c', 'c.id = pf.customer_id', 'left')
            ->join('users u', 'u.id = pf.created_by', 'left')
            ->join('users ap', 'ap.id = pf.approved_by', 'left')
            ->where('pf.id', $id)->get()->getRowArray();
        if (! $pf) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Possession form not found');
        }
        $html = view('pdf/handover_certificate', ['pf' => $pf, 'companyName' => get_setting('company_name', 'Balaji Realty')]);
        return (new ExportService())->streamPdf($html, $pf['form_code'] . '_Handover_Certificate.pdf');
    }

    public function auditHistoryAjax(string $entityType, int $entityId)
    {
        $map = [
            'customer'        => ['customer', 'kyc_document'],
            'channel_partner' => ['channel_partner'],
            'staff_profile'   => ['staff_profile'],
            'property'        => ['property', 'property_document'],
            'invoice'         => ['invoice'],
            'possession_form' => ['possession_form'],
        ];
        $types = $map[$entityType] ?? [$entityType];
        $logs  = $this->db->table('audit_logs al')
            ->select('al.*, u.full_name as actor_name')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->whereIn('al.entity_type', $types)
            ->where('al.entity_id', $entityId)
            ->orderBy('al.id', 'DESC')->limit(30)->get()->getResultArray();

        $docs = [];
        if (in_array($entityType, ['customer', 'channel_partner', 'staff_profile'], true)) {
            $kdType = $entityType === 'staff_profile' ? 'staff' : $entityType;
            $docs = $this->db->table('kyc_documents kd')
                ->select('kd.*, dt.name as doc_type_name, vu.full_name as verifier_name, uu.full_name as uploader_name')
                ->join('document_types dt', 'dt.id = kd.document_type_id', 'left')
                ->join('users vu', 'vu.id = kd.verified_by', 'left')
                ->join('users uu', 'uu.id = kd.uploaded_by', 'left')
                ->where(['kd.entity_type' => $kdType, 'kd.entity_id' => $entityId])
                ->orderBy('kd.id', 'DESC')->get()->getResultArray();
        } elseif ($entityType === 'property') {
            $docs = $this->db->table('property_documents pd')
                ->select('pd.*, dt.name as doc_type_name, vu.full_name as verifier_name, uu.full_name as uploader_name')
                ->join('document_types dt', 'dt.id = pd.document_type_id', 'left')
                ->join('users vu', 'vu.id = pd.verified_by', 'left')
                ->join('users uu', 'uu.id = pd.uploaded_by', 'left')
                ->where('pd.property_id', $entityId)
                ->orderBy('pd.id', 'DESC')->get()->getResultArray();
        }

        return $this->jsonSuccess(['logs' => $logs, 'documents' => $docs]);
    }

    private function ensureOpsAlert(int $userId, string $title, string $message, string $referenceType, int $referenceId): void
    {
        if ($userId <= 0) {
            return;
        }
        $recent = $this->db->table('notifications')
            ->where(['user_id' => $userId, 'title' => $title, 'reference_type' => $referenceType, 'reference_id' => $referenceId])
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
            ->get()->getRowArray();
        if (! $recent) {
            push_notification($userId, $title, $message, 'Expiry', $referenceType, $referenceId, '/operations/dashboard');
        }
    }
}
