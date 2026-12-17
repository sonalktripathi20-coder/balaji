<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $pendingCustKyc       = $db->table('customers')->whereIn('kyc_status', ['Pending', 'Submitted'])->where('deleted_at', null)->countAllResults();
        $pendingPartnerKyc    = $db->table('channel_partners')->where('kyc_status', 'Pending')->countAllResults();
        $pendingStaffKyc      = $db->table('staff_profiles')->where('kyc_status !=', 'Verified')->countAllResults();
        $expiringAgreements   = $db->table('agreements')->where('end_date !=', null)->where('end_date <=', date('Y-m-d', strtotime('+60 days')))->whereIn('status', ['Active', 'Expiring Soon'])->countAllResults();
        $overdueInvoices      = $db->table('invoices')->whereIn('status', ['Overdue', 'Pending', 'Partially Paid'])->countAllResults();
        $pendingPropDocs      = $db->table('property_documents')->where('status', 'Pending')->countAllResults();
        $scheduledInspections = $db->table('property_inspections')->whereIn('status', ['Scheduled', 'In Progress'])->countAllResults();
        $openMaintenance      = $db->table('maintenance_requests')->whereIn('status', ['Open', 'Assigned', 'In Progress'])->countAllResults();
        $pendingPropUpdates   = $db->table('properties')->where('deleted_at', null)->whereIn('status', ['Reserved', 'Under Maintenance'])->countAllResults();

        $kycQueue = $db->table('customers')
            ->whereIn('kyc_status', ['Pending', 'Submitted'])
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();

        $partnerKycQueue = $db->table('channel_partners')->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();

        $staffKycQueue = $db->table('staff_profiles sp')
            ->select('sp.*, u.full_name, u.email')
            ->join('users u', 'u.id = sp.user_id')
            ->orderBy('sp.id', 'ASC')->limit(8)->get()->getResultArray();

        $propDocsQueue = $db->table('property_documents pd')
            ->select('pd.*, p.property_code, dt.name as doc_type_name')
            ->join('properties p', 'p.id = pd.property_id')
            ->join('document_types dt', 'dt.id = pd.document_type_id', 'left')
            ->orderBy('pd.id', 'DESC')->limit(6)->get()->getResultArray();

        $properties = $db->table('properties p')
            ->select('p.id, p.property_code, p.title, p.status, l.name as location_name')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->where('p.deleted_at', null)->orderBy('p.id', 'DESC')->limit(8)->get()->getResultArray();

        $invoices = $db->table('invoices i')
            ->select('i.*, c.full_name as customer_name')
            ->join('customers c', 'c.id = i.customer_id')
            ->whereIn('i.status', ['Overdue', 'Pending', 'Partially Paid'])
            ->orderBy('i.due_date', 'ASC')->limit(6)->get()->getResultArray();

        $possessions = $db->table('possession_forms pf')
            ->select('pf.*, p.property_code, c.full_name as customer_name')
            ->join('properties p', 'p.id = pf.property_id')
            ->join('customers c', 'c.id = pf.customer_id', 'left')
            ->orderBy('pf.id', 'DESC')->limit(5)->get()->getResultArray();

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
        ]);
    }

    public function verifyPartnerKycAjax(int $id)
    {
        $status  = $this->request->getPost('kyc_status') === 'Rejected' ? 'Rejected' : 'Verified';
        $remarks = trim((string) $this->request->getPost('remarks'));
        $this->db->table('channel_partners')->where('id', $id)->update(['kyc_status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->db->table('kyc_documents')->where(['entity_type' => 'channel_partner', 'entity_id' => $id])->update(['verification_status' => $status, 'remarks' => $remarks ?: null, 'verified_by' => $this->currentUserId(), 'verified_at' => date('Y-m-d H:i:s')]);
        log_audit('VERIFY_PARTNER_KYC', 'operations', 'channel_partner', $id, "Marked partner #{$id} KYC as {$status}. {$remarks}");
        return $this->jsonSuccess([], "Partner KYC marked {$status}.");
    }

    public function verifyStaffKycAjax(int $id)
    {
        $status = $this->request->getPost('kyc_status') === 'Rejected' ? 'Rejected' : 'Verified';
        $this->db->table('staff_profiles')->where('id', $id)->update([
            'kyc_status'      => $status,
            'kyc_verified_by' => $this->currentUserId(),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);
        log_audit('VERIFY_STAFF_KYC', 'operations', 'staff_profile', $id, "Marked staff #{$id} KYC as {$status}");
        return $this->jsonSuccess([], "Staff KYC marked {$status}.");
    }

    public function verifyPropertyDocAjax(int $id)
    {
        $status  = $this->request->getPost('status') === 'Rejected' ? 'Rejected' : 'Verified';
        $remarks = trim((string) $this->request->getPost('remarks'));
        $this->db->table('property_documents')->where('id', $id)->update([
            'status'               => $status,
            'verification_remarks' => $remarks ?: null,
            'verified_by'          => $this->currentUserId(),
            'verified_at'          => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);
        log_audit('VERIFY_DOC', 'operations', 'property_document', $id, "Marked property document #{$id} as {$status}. {$remarks}");
        return $this->jsonSuccess([], "Document marked {$status}.");
    }

    public function updatePropertyStatusAjax(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['Available', 'Reserved', 'Rented', 'Sold', 'Under Maintenance', 'Inactive'], true)) {
            return $this->jsonError('Invalid property status.', 422);
        }
        $this->db->table('properties')->where('id', $id)->update([
            'status'     => $status,
            'is_active'  => $status === 'Inactive' ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        log_audit('PROPERTY_STATUS', 'operations', 'property', $id, "Operations updated property #{$id} status to {$status}");
        return $this->jsonSuccess([], "Property status updated to {$status}.");
    }
}
