<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\QrService;

class PropertyController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        return $this->renderView('properties/index', [
            'pageTitle'     => 'Property Portfolio',
            'pageSubtitle'  => 'Centralized inventory, status, documents, inspections & QR profiles',
            'zones'         => $db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'propertyTypes' => $db->table('property_types')->where('is_active', 1)->get()->getResultArray(),
            'builders'      => $db->table('builders')->where('is_active', 1)->get()->getResultArray(),
            'owners'        => $db->table('owners o')->select('o.id, o.owner_code, c.full_name')->join('customers c', 'c.id = o.customer_id')->where('o.is_active', 1)->get()->getResultArray(),
            'staffUsers'    => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'operations', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $builder = $this->db->table('properties p')
            ->select('p.*, z.name as zone_name, l.name as location_name, pt.name as property_type_name, spt.name as sub_type_name, oc.full_name as owner_name, su.full_name as staff_name, cu.full_name as created_by_name')
            ->join('zones z', 'z.id = p.zone_id', 'left')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->join('sub_property_types spt', 'spt.id = p.sub_property_type_id', 'left')
            ->join('owners o', 'o.id = p.owner_id', 'left')
            ->join('customers oc', 'oc.id = o.customer_id', 'left')
            ->join('users su', 'su.id = p.assigned_staff_id', 'left')
            ->join('users cu', 'cu.id = p.created_by', 'left')
            ->where('p.deleted_at', null);

        // Role-based scope isolation: Staff sees assigned properties or properties they added
        if (in_array($this->currentRole(), ['staff', 'telecaller'], true)) {
            $uid = $this->currentUserId();
            $builder->groupStart()
                ->where('p.assigned_staff_id', $uid)
                ->orWhere('p.created_by', $uid)
                ->groupEnd();
        } elseif ($this->currentRole() === 'owner') {
            $builder->where('p.owner_id', $this->getLinkedOwnerId() ?? 0);
        } elseif ($this->currentRole() === 'channel_partner') {
            $cpId = $this->getLinkedChannelPartnerId() ?? 0;
            $refProps  = array_column($this->db->table('referrals')->select('property_id')->where('channel_partner_id', $cpId)->where('property_id !=', null)->get()->getResultArray(), 'property_id');
            $dealProps = array_column($this->db->table('deals')->select('property_id')->where('channel_partner_id', $cpId)->get()->getResultArray(), 'property_id');
            $allowedIds = array_values(array_unique(array_filter(array_merge($refProps, $dealProps))));
            $builder->whereIn('p.id', $allowedIds ?: [-1]);
        }

        if ($q = trim((string) $this->request->getGet('q'))) {
            $builder->groupStart()
                ->like('p.title', $q)
                ->orLike('p.property_code', $q)
                ->orLike('l.name', $q)
                ->groupEnd();
        }
        if ($zoneId = (int) $this->request->getGet('zone_id')) {
            $builder->where('p.zone_id', $zoneId);
        }
        if ($locId = (int) $this->request->getGet('location_id')) {
            $builder->where('p.location_id', $locId);
        }
        if ($status = trim((string) $this->request->getGet('status'))) {
            $builder->where('p.status', $status);
        }

        $rows = $builder->orderBy('p.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveAjax()
    {
        if (! has_permission('properties.create') && ! has_permission('properties.edit')) {
            return $this->jsonError('Forbidden.', 403);
        }

        $rules = [
            'title'            => 'required|min_length[3]',
            'service_category' => 'required|in_list[Buy,Rent,Both]',
            'status'           => 'required|in_list[Available,Reserved,Rented,Sold,Under Maintenance,Inactive]',
        ];
        if (! $this->validate($rules)) {
            return $this->jsonError('Validation failed.', 422, $this->validator->getErrors());
        }

        $id  = (int) $this->request->getPost('id');
        $now = date('Y-m-d H:i:s');

        // Look up location lat/lng fallback if not provided
        $lat = $this->request->getPost('latitude');
        $lng = $this->request->getPost('longitude');
        $locId = (int) $this->request->getPost('location_id') ?: null;
        if (($lat === '' || $lat === null) && $locId) {
            $loc = $this->db->table('locations')->where('id', $locId)->get()->getRowArray();
            if ($loc) {
                $lat = $loc['latitude'];
                $lng = $loc['longitude'];
            }
        }

        $amenitiesRaw = trim((string) $this->request->getPost('amenities'));
        $amenitiesArr = $amenitiesRaw !== '' ? array_values(array_filter(array_map('trim', explode(',', $amenitiesRaw)))) : [];

        $assignedStaffId = $this->currentRole() === 'staff'
            ? $this->currentUserId()
            : ((int) $this->request->getPost('assigned_staff_id') ?: $this->currentUserId());

        $data = [
            'title'                => trim((string) $this->request->getPost('title')),
            'owner_id'             => (int) $this->request->getPost('owner_id') ?: null,
            'assigned_staff_id'    => $assignedStaffId,
            'zone_id'              => (int) $this->request->getPost('zone_id') ?: null,
            'location_id'          => $locId,
            'sub_location_id'      => (int) $this->request->getPost('sub_location_id') ?: null,
            'property_type_id'     => (int) $this->request->getPost('property_type_id') ?: null,
            'sub_property_type_id' => (int) $this->request->getPost('sub_property_type_id') ?: null,
            'builder_id'           => (int) $this->request->getPost('builder_id') ?: null,
            'building_id'          => (int) $this->request->getPost('building_id') ?: null,
            'unit_number'          => trim((string) $this->request->getPost('unit_number')),
            'floor_number'         => trim((string) $this->request->getPost('floor_number')),
            'bhk'                  => trim((string) $this->request->getPost('bhk')),
            'carpet_area'          => (float) $this->request->getPost('carpet_area'),
            'builtup_area'         => (float) $this->request->getPost('builtup_area'),
            'furnishing_status'    => (string) ($this->request->getPost('furnishing_status') ?: 'Semi-Furnished'),
            'service_category'     => (string) $this->request->getPost('service_category'),
            'expected_sale_price'  => (float) $this->request->getPost('expected_sale_price'),
            'expected_rent'        => (float) $this->request->getPost('expected_rent'),
            'security_deposit'     => (float) $this->request->getPost('security_deposit'),
            'maintenance_charges'  => (float) $this->request->getPost('maintenance_charges'),
            'status'               => (string) $this->request->getPost('status'),
            'latitude'             => $lat ?: null,
            'longitude'            => $lng ?: null,
            'amenities_json'       => json_encode($amenitiesArr),
            'description'          => trim((string) $this->request->getPost('description')),
            'updated_at'           => $now,
        ];

        if ($id > 0) {
            if ($this->currentRole() === 'staff') {
                $existing = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
                if (! $existing || ((int) $existing['assigned_staff_id'] !== $this->currentUserId() && (int) $existing['created_by'] !== $this->currentUserId())) {
                    return $this->jsonError('You can only edit properties assigned to or created by you.', 403);
                }
            }
            $this->db->table('properties')->where('id', $id)->update($data);
            log_audit('UPDATE', 'properties', 'property', $id, "Updated property {$data['title']}");
            $propId = $id;
            $msg = 'Property updated successfully.';
        } else {
            $code = generate_code('BRP-' . date('Y'), 'properties', 'property_code', 3);
            $data['property_code'] = $code;
            $data['qr_token']      = 'qr-' . strtolower($code) . '-' . substr(bin2hex(random_bytes(4)), 0, 6);
            $data['created_by']    = $this->currentUserId();
            $data['is_active']     = 1;
            $data['created_at']    = $now;
            $this->db->table('properties')->insert($data);
            $propId = (int) $this->db->insertID();
            log_audit('CREATE', 'properties', 'property', $propId, "Registered property {$code} ({$data['title']})");
            if ($this->currentRole() === 'staff') {
                push_notification(1, "New Property by Staff: {$code}", "{$data['title']} registered by " . (current_user()['full_name'] ?? 'Staff'), 'Info', 'property', $propId, '/properties');
            } elseif ($assignedStaffId !== $this->currentUserId()) {
                push_notification($assignedStaffId, "Property Assigned: {$code}", "Admin assigned property '{$data['title']}' to you.", 'Info', 'property', $propId, '/properties');
            }
            $msg = "Property {$code} registered successfully.";
        }

        // Handle optional uploaded images
        $files = $this->request->getFileMultiple('images');
        if ($files) {
            foreach ($files as $idx => $file) {
                if ($file && $file->isValid() && ! $file->hasMoved()) {
                    try {
                        $saved = safe_upload($file, 'properties', ['jpg', 'jpeg', 'png', 'webp']);
                        if ($saved) {
                            $this->db->table('property_images')->insert([
                                'property_id' => $propId,
                                'file_name'   => $saved['file_name'],
                                'file_path'   => $saved['file_path'],
                                'is_primary'  => $idx === 0 ? 1 : 0,
                                'uploaded_by' => $this->currentUserId(),
                                'created_at'  => $now,
                            ]);
                        }
                    } catch (\Throwable $e) {
                        // Ignore invalid optional file
                    }
                }
            }
        }

        return $this->jsonSuccess(['id' => $propId], $msg);
    }

    public function assignStaffAjax(int $id)
    {
        if (! in_array($this->currentRole(), ['super_admin', 'operations'], true)) {
            return $this->jsonError('Only Super Admin or Operations can assign property work to staff.', 403);
        }
        $prop = $this->db->table('properties')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $prop) {
            return $this->jsonError('Property not found.', 404);
        }
        $staffId = (int) $this->request->getPost('assigned_staff_id');
        if (! $staffId) {
            return $this->jsonError('Please select a staff member.', 422);
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('properties')->where('id', $id)->update([
            'assigned_staff_id' => $staffId,
            'updated_at'        => $now,
        ]);

        $workTitle = trim((string) $this->request->getPost('work_title'));
        $workNotes = trim((string) $this->request->getPost('work_notes'));
        if ($workTitle !== '') {
            $taskCode = generate_code('TSK-' . date('Y'), 'tasks', 'task_code', 3);
            $deadline = $this->request->getPost('deadline') ?: date('Y-m-d 18:00:00', strtotime('+3 days'));
            $this->db->table('tasks')->insert([
                'task_code'   => $taskCode,
                'title'       => $workTitle,
                'description' => $workNotes ?: "Assigned work for property {$prop['property_code']} ({$prop['title']})",
                'assigned_to' => $staffId,
                'assigned_by' => $this->currentUserId(),
                'property_id' => $id,
                'priority'    => (string) ($this->request->getPost('priority') ?: 'High'),
                'start_date'  => date('Y-m-d'),
                'deadline'    => str_replace('T', ' ', $deadline),
                'status'      => 'Pending',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        push_notification(
            $staffId,
            "Work Assigned: {$prop['property_code']}",
            ($workTitle !== '' ? "{$workTitle} — " : '') . "Property '{$prop['title']}' has been assigned to you.",
            'Task',
            'property',
            $id,
            '/staff/dashboard'
        );
        log_audit('ASSIGN_STAFF', 'properties', 'property', $id, "Assigned {$prop['property_code']} to staff user #{$staffId}");

        return $this->jsonSuccess([], "Property {$prop['property_code']} assigned to staff successfully.");
    }

    private function canStaffAccessProperty(array $prop): bool
    {
        if (! in_array($this->currentRole(), ['staff', 'telecaller'], true)) {
            return true;
        }
        $uid = $this->currentUserId();
        return ((int) ($prop['assigned_staff_id'] ?? 0) === $uid) || ((int) ($prop['created_by'] ?? 0) === $uid);
    }

    public function deactivateAjax(int $id)
    {
        $row = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return $this->jsonError('Property not found.', 404);
        }
        if (! $this->canStaffAccessProperty($row)) {
            return $this->jsonError('Access Denied: Property is not assigned to you.', 403);
        }
        $newStatus = $row['status'] === 'Inactive' ? 'Available' : 'Inactive';
        $this->db->table('properties')->where('id', $id)->update([
            'status'     => $newStatus,
            'is_active'  => $newStatus === 'Inactive' ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        log_audit('STATUS_CHANGE', 'properties', 'property', $id, "Changed property {$row['property_code']} status to {$newStatus}");
        return $this->jsonSuccess(['status' => $newStatus], "Property marked as {$newStatus}.");
    }

    public function view(int $id)
    {
        $prop = $this->db->table('properties p')
            ->select('p.*, z.name as zone_name, l.name as location_name, sl.name as sub_location_name, pt.name as property_type_name, spt.name as sub_type_name, b.name as builder_name, bg.name as building_name, oc.full_name as owner_name, oc.mobile as owner_mobile, su.full_name as staff_name')
            ->join('zones z', 'z.id = p.zone_id', 'left')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('sub_locations sl', 'sl.id = p.sub_location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->join('sub_property_types spt', 'spt.id = p.sub_property_type_id', 'left')
            ->join('builders b', 'b.id = p.builder_id', 'left')
            ->join('buildings bg', 'bg.id = p.building_id', 'left')
            ->join('owners o', 'o.id = p.owner_id', 'left')
            ->join('customers oc', 'oc.id = o.customer_id', 'left')
            ->join('users su', 'su.id = p.assigned_staff_id', 'left')
            ->where('p.id', $id)->where('p.deleted_at', null)
            ->get()->getRowArray();

        if (! $prop) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Property not found');
        }

        // Strict server-side ownership check for owner & staff roles
        if ($this->currentRole() === 'owner' && (int) $prop['owner_id'] !== (int) $this->getLinkedOwnerId()) {
            return $this->denyAccess('You can only view your own properties.');
        }
        if (! $this->canStaffAccessProperty($prop)) {
            return $this->denyAccess('Access Denied: This property is not assigned to you.');
        }

        $qrUrl = base_url('property/qr/' . ($prop['qr_token'] ?: $prop['property_code']));
        $qrImg = (new QrService())->generateDataUri($qrUrl);

        return $this->renderView('properties/view', [
            'pageTitle'    => $prop['property_code'] . ' — Property 360',
            'pageSubtitle' => $prop['title'],
            'prop'         => $prop,
            'qrImg'        => $qrImg,
            'qrUrl'        => $qrUrl,
            'images'       => $this->db->table('property_images')->where('property_id', $id)->get()->getResultArray(),
            'documents'    => $this->db->table('property_documents pd')->select('pd.*, dt.name as doc_type_name')->join('document_types dt', 'dt.id = pd.document_type_id', 'left')->where('pd.property_id', $id)->get()->getResultArray(),
            'docTypes'     => $this->db->table('document_types')->where('is_active', 1)->get()->getResultArray(),
            'inspections'  => $this->db->table('property_inspections pi')->select('pi.*, u.full_name as inspector_name')->join('users u', 'u.id = pi.inspector_id', 'left')->where('pi.property_id', $id)->orderBy('pi.inspection_date', 'DESC')->get()->getResultArray(),
            'maintenance'  => $this->db->table('maintenance_requests')->where('property_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
            'deals'        => $this->db->table('deals d')->select('d.*, c.full_name as customer_name')->join('customers c', 'c.id = d.customer_id')->where('d.property_id', $id)->orderBy('d.id', 'DESC')->get()->getResultArray(),
            'expenses'     => $this->db->table('expenses e')->select('e.*, ec.name as category_name')->join('expense_categories ec', 'ec.id = e.expense_category_id', 'left')->where('e.property_id', $id)->orderBy('e.expense_date', 'DESC')->get()->getResultArray(),
            'agreements'   => $this->db->table('agreements')->where('property_id', $id)->orderBy('id', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function addInspectionAjax(int $id)
    {
        $prop = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
        if (! $prop || ! $this->canStaffAccessProperty($prop)) {
            return $this->jsonError('Access Denied: Property not found or not assigned to you.', 403);
        }
        $this->db->table('property_inspections')->insert([
            'property_id'          => $id,
            'inspector_id'         => $this->currentUserId(),
            'inspection_date'      => $this->request->getPost('inspection_date') ?: date('Y-m-d'),
            'condition_rating'     => (string) ($this->request->getPost('condition_rating') ?: 'Good'),
            'summary'              => trim((string) $this->request->getPost('summary')),
            'issues_found'         => trim((string) $this->request->getPost('issues_found')) ?: null,
            'next_inspection_date' => $this->request->getPost('next_inspection_date') ?: null,
            'created_at'           => date('Y-m-d H:i:s'),
        ]);
        log_audit('CREATE', 'properties', 'inspection', $id, "Logged inspection for property #{$id}");
        return $this->jsonSuccess([], 'Inspection record added.');
    }

    public function uploadDocumentAjax(int $id)
    {
        $prop = $this->db->table('properties')->where('id', $id)->get()->getRowArray();
        if (! $prop || ! $this->canStaffAccessProperty($prop)) {
            return $this->jsonError('Access Denied: Property not found or not assigned to you.', 403);
        }
        try {
            $file = $this->request->getFile('document_file');
            if (! $file || ! $file->isValid()) {
                return $this->jsonError('Please choose a valid file.', 422);
            }
            $fileHash = sha1_file($file->getTempName());
            $dup = $this->db->table('property_documents')
                ->where(['property_id' => $id, 'document_hash' => $fileHash])
                ->whereIn('status', ['Pending', 'Verified'])
                ->get()->getRowArray();
            if ($dup) {
                return $this->jsonError("Duplicate Document Blocked: This exact file was already uploaded as '{$dup['title']}' (v{$dup['version']}).", 422);
            }

            $saved = safe_upload($file, 'documents', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']);
            if (! $saved) {
                return $this->jsonError('Please choose a valid file.', 422);
            }
            $docTypeId = (int) $this->request->getPost('document_type_id') ?: null;
            $title     = trim((string) $this->request->getPost('title')) ?: $saved['file_name'];

            $verQ = $this->db->table('property_documents')->selectMax('version', 'max_ver')->where('property_id', $id);
            if ($docTypeId) {
                $verQ->where('document_type_id', $docTypeId);
            } else {
                $verQ->where('LOWER(title)', strtolower($title));
            }
            $maxVerRow = $verQ->get()->getRowArray();
            $nextVer   = ((int) ($maxVerRow['max_ver'] ?? 0)) + 1;

            $this->db->table('property_documents')->insert([
                'property_id'        => $id,
                'document_type_id'   => $docTypeId,
                'title'              => $title,
                'file_name'          => $saved['file_name'],
                'file_path'          => $saved['file_path'],
                'document_hash'      => $fileHash,
                'checklist_category' => trim((string) $this->request->getPost('checklist_category')) ?: 'Ownership',
                'version'            => $nextVer,
                'status'             => 'Pending',
                'uploaded_by'        => $this->currentUserId(),
                'expiry_date'        => $this->request->getPost('expiry_date') ?: null,
                'created_at'         => date('Y-m-d H:i:s'),
                'updated_at'         => date('Y-m-d H:i:s'),
            ]);
            log_audit('UPLOAD', 'properties', 'property_document', $id, "Uploaded property document '{$title}' v{$nextVer} ({$saved['file_name']})");
            return $this->jsonSuccess(['version' => $nextVer], "Document uploaded (v{$nextVer}).");
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }
    }

    public function map()
    {
        $props = $this->db->table('properties p')
            ->select('p.id, p.property_code, p.title, p.status, p.service_category, p.expected_sale_price, p.expected_rent, p.carpet_area, p.bhk, p.latitude, p.longitude, z.name as zone_name, l.name as location_name, pt.name as property_type_name')
            ->join('zones z', 'z.id = p.zone_id', 'left')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->where('p.deleted_at', null)
            ->get()->getResultArray();

        return $this->renderView('properties/map', [
            'pageTitle'     => 'Interactive Property Map',
            'pageSubtitle'  => 'Zone, location, type, price & availability map across Mumbai, Navi Mumbai & Pune',
            'properties'    => $props,
            'zones'         => $this->db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'locations'     => $this->db->table('locations')->where('is_active', 1)->get()->getResultArray(),
            'propertyTypes' => $this->db->table('property_types')->where('is_active', 1)->get()->getResultArray(),
            'mapApiKey'     => (string) get_setting('map_api_key', ''),
        ]);
    }

    public function qrPublic(string $token)
    {
        $prop = $this->db->table('properties p')
            ->select('p.*, z.name as zone_name, l.name as location_name, pt.name as property_type_name, b.name as building_name')
            ->join('zones z', 'z.id = p.zone_id', 'left')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->join('buildings b', 'b.id = p.building_id', 'left')
            ->groupStart()->where('p.qr_token', $token)->orWhere('p.property_code', $token)->groupEnd()
            ->where('p.deleted_at', null)
            ->get()->getRowArray();

        if (! $prop) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('QR Property Profile not found');
        }
        return view('properties/qr_public', [
            'prop'        => $prop,
            'companyName' => get_setting('company_name', 'Balaji Realty'),
            'companyPhone'=> get_setting('company_phone', '+91 22 4890 7700'),
        ]);
    }
}
