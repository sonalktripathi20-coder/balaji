<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class CustomerController extends BaseController
{
    public function index()
    {
        return $this->renderView('customers/index', [
            'pageTitle'     => 'Customers & KYC',
            'pageSubtitle'  => 'Centralized customer registry with multi-role mapping & KYC verification',
            'industryTypes' => $this->db->table('industry_types')->where('is_active', 1)->get()->getResultArray(),
            'staffUsers'    => $this->db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'operations', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $builder = $this->db->table('customers c')
            ->select('c.*, it.name as industry_name, su.full_name as staff_name')
            ->join('industry_types it', 'it.id = c.industry_type_id', 'left')
            ->join('users su', 'su.id = c.assigned_staff_id', 'left')
            ->where('c.deleted_at', null);

        if (in_array($this->currentRole(), ['staff', 'telecaller'], true)) {
            $builder->where('c.assigned_staff_id', $this->currentUserId());
        } elseif ($this->currentRole() === 'channel_partner') {
            $cpId = $this->getLinkedChannelPartnerId() ?? 0;
            $cpCustIds = array_column($this->db->table('deals')->select('customer_id')->where('channel_partner_id', $cpId)->get()->getResultArray(), 'customer_id');
            $builder->whereIn('c.id', $cpCustIds ?: [-1]);
        }
        if ($q = trim((string) $this->request->getGet('q'))) {
            $builder->groupStart()
                ->like('c.full_name', $q)
                ->orLike('c.customer_code', $q)
                ->orLike('c.mobile', $q)
                ->orLike('c.pan_number', $q)
                ->groupEnd();
        }
        if ($kyc = trim((string) $this->request->getGet('kyc_status'))) {
            $builder->where('c.kyc_status', $kyc);
        }

        $rows = $builder->orderBy('c.id', 'DESC')->get()->getResultArray();
        // Attach roles array for each customer
        $roleRows = $this->db->table('customer_roles')->get()->getResultArray();
        $rolesByCust = [];
        foreach ($roleRows as $rr) {
            $rolesByCust[$rr['customer_id']][] = $rr['role_type'];
        }
        foreach ($rows as &$r) {
            $r['roles'] = $rolesByCust[$r['id']] ?? [];
        }
        return $this->jsonSuccess($rows);
    }

    public function saveAjax()
    {
        if (! has_permission('customers.create') && ! has_permission('customers.edit')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $rules = [
            'full_name' => 'required|min_length[2]',
            'mobile'    => 'required|min_length[8]',
        ];
        if (! $this->validate($rules)) {
            return $this->jsonError('Name and valid mobile number are required.', 422, $this->validator->getErrors());
        }

        $id   = (int) $this->request->getPost('id');
        $now  = date('Y-m-d H:i:s');
        $roles = $this->request->getPost('roles') ?? ['Buyer'];
        if (! is_array($roles)) {
            $roles = [$roles];
        }

        $data = [
            'full_name'         => trim((string) $this->request->getPost('full_name')),
            'mobile'            => trim((string) $this->request->getPost('mobile')),
            'alt_mobile'        => trim((string) $this->request->getPost('alt_mobile')) ?: null,
            'email'             => trim((string) $this->request->getPost('email')) ?: null,
            'address'           => trim((string) $this->request->getPost('address')) ?: null,
            'city'              => trim((string) $this->request->getPost('city')) ?: null,
            'dob'               => $this->request->getPost('dob') ?: null,
            'pan_number'        => strtoupper(trim((string) $this->request->getPost('pan_number'))) ?: null,
            'aadhaar_last4'     => trim((string) $this->request->getPost('aadhaar_last4')) ?: null,
            'industry_type_id'  => (int) $this->request->getPost('industry_type_id') ?: null,
            'assigned_staff_id' => (int) $this->request->getPost('assigned_staff_id') ?: $this->currentUserId(),
            'notes'             => trim((string) $this->request->getPost('notes')) ?: null,
            'updated_at'        => $now,
        ];

        if ($id > 0) {
            $this->db->table('customers')->where('id', $id)->update($data);
            $custId = $id;
            $msg = 'Customer updated successfully.';
            log_audit('UPDATE', 'customers', 'customer', $custId, "Updated customer {$data['full_name']}");
        } else {
            $code = generate_code('CUST', 'customers', 'customer_code', 4);
            $data['customer_code']     = $code;
            $data['kyc_status']        = 'Pending';
            $data['registration_date'] = date('Y-m-d');
            $data['is_active']         = 1;
            $data['created_at']        = $now;
            $this->db->table('customers')->insert($data);
            $custId = (int) $this->db->insertID();
            $msg = "Customer {$code} created successfully.";
            log_audit('CREATE', 'customers', 'customer', $custId, "Created customer {$code} ({$data['full_name']})");
        }

        // Sync multi-role records cleanly
        $this->db->table('customer_roles')->where('customer_id', $custId)->delete();
        $allowedRoles = ['Buyer', 'Seller', 'Owner', 'Tenant', 'Investor'];
        foreach ($roles as $rt) {
            if (in_array($rt, $allowedRoles, true)) {
                $this->db->table('customer_roles')->insert([
                    'customer_id' => $custId,
                    'role_type'   => $rt,
                    'created_at'  => $now,
                ]);
                if ($rt === 'Owner' && ! $this->db->table('owners')->where('customer_id', $custId)->get()->getRowArray()) {
                    $this->db->table('owners')->insert([
                        'customer_id' => $custId,
                        'owner_code'  => generate_code('OWN', 'owners', 'owner_code', 3),
                        'pan_number'  => $data['pan_number'],
                        'is_active'   => 1,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
                if ($rt === 'Tenant' && ! $this->db->table('tenants')->where('customer_id', $custId)->get()->getRowArray()) {
                    $this->db->table('tenants')->insert([
                        'customer_id' => $custId,
                        'tenant_code' => generate_code('TEN', 'tenants', 'tenant_code', 3),
                        'is_active'   => 1,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }

        return $this->jsonSuccess(['id' => $custId], $msg);
    }

    public function view(int $id)
    {
        $cust = $this->db->table('customers c')
            ->select('c.*, it.name as industry_name, su.full_name as staff_name')
            ->join('industry_types it', 'it.id = c.industry_type_id', 'left')
            ->join('users su', 'su.id = c.assigned_staff_id', 'left')
            ->where('c.id', $id)->where('c.deleted_at', null)->get()->getRowArray();

        if (! $cust) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Customer not found');
        }
        if ($this->currentRole() === 'staff' && (int) $cust['assigned_staff_id'] !== $this->currentUserId()) {
            return $this->denyAccess('You can only view customers assigned to you.');
        }

        $roles = array_column($this->db->table('customer_roles')->where('customer_id', $id)->get()->getResultArray(), 'role_type');
        $kycDocs = $this->db->table('kyc_documents kd')
            ->select('kd.*, dt.name as doc_type_name')
            ->join('document_types dt', 'dt.id = kd.document_type_id', 'left')
            ->where(['kd.entity_type' => 'customer', 'kd.entity_id' => $id])
            ->orderBy('kd.id', 'DESC')->get()->getResultArray();

        // Linked properties via Owner profile, Agreements (Tenant), or Deals (Buyer)
        $owner = $this->db->table('owners')->where('customer_id', $id)->get()->getRowArray();
        $tenant = $this->db->table('tenants')->where('customer_id', $id)->get()->getRowArray();

        $properties = $this->db->table('properties p')
            ->select('p.id, p.property_code, p.title, p.status')
            ->join('deals d', 'd.property_id = p.id', 'left')
            ->join('agreements a', 'a.property_id = p.id', 'left')
            ->groupStart()
                ->where('d.customer_id', $id)
                ->orWhere('a.customer_id', $id)
                ->orWhere('p.owner_id', $owner['id'] ?? -1)
            ->groupEnd()
            ->groupBy('p.id')->get()->getResultArray();

        return $this->renderView('customers/view', [
            'pageTitle'  => $cust['customer_code'] . ' — Customer 360',
            'pageSubtitle' => $cust['full_name'],
            'cust'       => $cust,
            'roles'      => $roles,
            'kycDocs'    => $kycDocs,
            'docTypes'   => $this->db->table('document_types')->where('category', 'KYC Documents')->where('is_active', 1)->get()->getResultArray(),
            'properties' => $properties,
            'invoices'   => $this->db->table('invoices')->where('customer_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'payments'   => $this->db->table('payments pm')->select('pm.*, i.invoice_number')->join('invoices i', 'i.id = pm.invoice_id')->where('pm.customer_id', $id)->orderBy('pm.id', 'DESC')->get()->getResultArray(),
            'expenses'   => $this->db->table('expenses')->where('customer_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'inquiries'  => $this->db->table('leads l')->select('l.*, s.name as stage_name')->join('inquiry_stages s', 's.id = l.stage_id', 'left')->where('l.customer_id', $id)->orderBy('l.id', 'DESC')->get()->getResultArray(),
            'calls'      => $this->db->table('call_logs cl')->select('cl.*, u.full_name as caller_name')->join('users u', 'u.id = cl.telecaller_id')->where('cl.customer_id', $id)->orderBy('cl.called_at', 'DESC')->get()->getResultArray(),
            'timeline'   => $this->db->table('audit_logs')->where('entity_type', 'customer')->where('entity_id', $id)->orderBy('id', 'DESC')->limit(15)->get()->getResultArray(),
        ]);
    }

    public function uploadKycAjax(int $id)
    {
        try {
            $docTypeId = (int) $this->request->getPost('document_type_id') ?: null;
            $docNumber = trim((string) $this->request->getPost('document_number'));
            $expiry    = trim((string) $this->request->getPost('expiry_date')) ?: null;

            if ($docNumber !== '') {
                $dupQ = $this->db->table('kyc_documents')
                    ->where(['entity_type' => 'customer', 'entity_id' => $id, 'document_number' => $docNumber])
                    ->whereIn('verification_status', ['Pending', 'Verified']);
                if ($docTypeId) {
                    $dupQ->where('document_type_id', $docTypeId);
                }
                if ($dupQ->get()->getRowArray()) {
                    return $this->jsonError("Duplicate KYC Document Blocked: {$docNumber} is already Pending or Verified.", 422);
                }
            }

            $file = $this->request->getFile('kyc_file');
            $saved = safe_upload($file, 'kyc', ['pdf', 'jpg', 'jpeg', 'png']);
            if (! $saved) {
                return $this->jsonError('Please choose a valid KYC document.', 422);
            }
            $now = date('Y-m-d H:i:s');
            $this->db->table('kyc_documents')->insert([
                'entity_type'         => 'customer',
                'entity_id'           => $id,
                'document_type_id'    => $docTypeId,
                'document_number'     => $docNumber,
                'file_name'           => $saved['file_name'],
                'file_path'           => $saved['file_path'],
                'verification_status' => 'Pending',
                'expiry_date'         => $expiry,
                'remarks'             => trim((string) $this->request->getPost('remarks')) ?: null,
                'uploaded_by'         => $this->currentUserId(),
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
            $this->db->table('customers')->where('id', $id)->update(['kyc_status' => 'Submitted', 'kyc_remarks' => null, 'updated_at' => $now]);
            log_audit('UPLOAD', 'customers', 'customer', $id, "Uploaded KYC document {$saved['file_name']}");
            return $this->jsonSuccess([], 'KYC document uploaded and marked Submitted.');
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }

    public function verifyKycAjax(int $id)
    {
        if (! has_permission('customers.kyc_verify')) {
            return $this->jsonError('Only Operations or Super Admin can verify KYC.', 403);
        }
        $status = (string) $this->request->getPost('kyc_status');
        if (! in_array($status, ['Verified', 'Rejected'], true)) {
            return $this->jsonError('Invalid KYC verification status.', 422);
        }
        $remarks = trim((string) ($this->request->getPost('rejection_reason') ?? $this->request->getPost('kyc_remarks') ?? $this->request->getPost('remarks') ?? ''));
        if ($status === 'Rejected' && $remarks === '') {
            return $this->jsonError('Mandatory rejection reason is required when rejecting Customer KYC.', 422);
        }

        // Maker-checker enforcement: verifier cannot verify/reject their own uploaded KYC submission
        $latestDoc = $this->db->table('kyc_documents')
            ->where(['entity_type' => 'customer', 'entity_id' => $id])
            ->orderBy('id', 'DESC')->get()->getRowArray();
        if ($latestDoc && (int) ($latestDoc['uploaded_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot verify or reject a Customer KYC document you uploaded yourself.', 403);
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('customers')->where('id', $id)->update([
            'kyc_status'      => $status,
            'kyc_verified_by' => $this->currentUserId(),
            'kyc_verified_at' => $now,
            'kyc_remarks'     => $remarks ?: null,
            'updated_at'      => $now,
        ]);
        $this->db->table('kyc_documents')->where(['entity_type' => 'customer', 'entity_id' => $id])->update([
            'verification_status' => $status,
            'verified_by'         => $this->currentUserId(),
            'verified_at'         => $now,
            'remarks'             => $remarks ?: null,
            'rejection_reason'    => $status === 'Rejected' ? $remarks : null,
            'updated_at'          => $now,
        ]);
        log_audit('VERIFY_KYC', 'customers', 'customer', $id, "Marked Customer #{$id} KYC as {$status}" . ($remarks ? ": {$remarks}" : ''));
        return $this->jsonSuccess([], "Customer KYC marked as {$status}.");
    }
}
