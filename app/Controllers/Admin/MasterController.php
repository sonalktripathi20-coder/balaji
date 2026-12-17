<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class MasterController extends BaseController
{
    private function definitions(): array
    {
        return [
            'zones' => [
                'title'  => 'Zones',
                'table'  => 'zones',
                'fields' => [
                    ['name' => 'name', 'label' => 'Zone Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Zone Code', 'type' => 'text', 'required' => true],
                    ['name' => 'state', 'label' => 'State', 'type' => 'text', 'default' => 'Maharashtra'],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'locations' => [
                'title'  => 'Locations',
                'table'  => 'locations',
                'joins'  => [['zones', 'zones.id = locations.zone_id', 'zones.name as parent_name']],
                'fields' => [
                    ['name' => 'zone_id', 'label' => 'Zone', 'type' => 'select', 'source' => 'zones', 'required' => true],
                    ['name' => 'name', 'label' => 'Location Name', 'type' => 'text', 'required' => true],
                    ['name' => 'city', 'label' => 'City', 'type' => 'text', 'default' => 'Mumbai'],
                    ['name' => 'pincode', 'label' => 'Pincode', 'type' => 'text'],
                    ['name' => 'latitude', 'label' => 'Latitude', 'type' => 'number', 'step' => '0.000001'],
                    ['name' => 'longitude', 'label' => 'Longitude', 'type' => 'number', 'step' => '0.000001'],
                ],
            ],
            'sub_locations' => [
                'title'  => 'Sub-Locations',
                'table'  => 'sub_locations',
                'joins'  => [['locations', 'locations.id = sub_locations.location_id', 'locations.name as parent_name']],
                'fields' => [
                    ['name' => 'location_id', 'label' => 'Location', 'type' => 'select', 'source' => 'locations', 'required' => true],
                    ['name' => 'name', 'label' => 'Sub-Location Name', 'type' => 'text', 'required' => true],
                    ['name' => 'landmark', 'label' => 'Landmark', 'type' => 'text'],
                    ['name' => 'pincode', 'label' => 'Pincode', 'type' => 'text'],
                ],
            ],
            'property_types' => [
                'title'  => 'Property Types',
                'table'  => 'property_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Property Type', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'sub_property_types' => [
                'title'  => 'Sub-Property Types',
                'table'  => 'sub_property_types',
                'joins'  => [['property_types', 'property_types.id = sub_property_types.property_type_id', 'property_types.name as parent_name']],
                'fields' => [
                    ['name' => 'property_type_id', 'label' => 'Property Type', 'type' => 'select', 'source' => 'property_types', 'required' => true],
                    ['name' => 'name', 'label' => 'Sub-Type Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'builders' => [
                'title'  => 'Builders / Developers',
                'table'  => 'builders',
                'fields' => [
                    ['name' => 'name', 'label' => 'Builder Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'contact_person', 'label' => 'Contact Person', 'type' => 'text'],
                    ['name' => 'mobile', 'label' => 'Mobile', 'type' => 'text'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'rera_number', 'label' => 'RERA Number', 'type' => 'text'],
                ],
            ],
            'buildings' => [
                'title'  => 'Buildings / Projects',
                'table'  => 'buildings',
                'joins'  => [['builders', 'builders.id = buildings.builder_id', 'builders.name as parent_name']],
                'fields' => [
                    ['name' => 'builder_id', 'label' => 'Builder', 'type' => 'select', 'source' => 'builders'],
                    ['name' => 'zone_id', 'label' => 'Zone', 'type' => 'select', 'source' => 'zones'],
                    ['name' => 'location_id', 'label' => 'Location', 'type' => 'select', 'source' => 'locations'],
                    ['name' => 'name', 'label' => 'Building Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Building Code', 'type' => 'text', 'required' => true],
                    ['name' => 'total_floors', 'label' => 'Total Floors', 'type' => 'number', 'default' => 10],
                    ['name' => 'rera_id', 'label' => 'RERA ID', 'type' => 'text'],
                ],
            ],
            'document_types' => [
                'title'  => 'Document Types',
                'table'  => 'document_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Document Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'required' => true],
                    ['name' => 'is_mandatory', 'label' => 'Mandatory (1/0)', 'type' => 'number', 'default' => 0],
                    ['name' => 'has_expiry', 'label' => 'Has Expiry (1/0)', 'type' => 'number', 'default' => 0],
                ],
            ],
            'staff_types' => [
                'title'  => 'Staff Types',
                'table'  => 'staff_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Staff Type', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'inquiry_stages' => [
                'title'  => 'Inquiry Stages',
                'table'  => 'inquiry_stages',
                'fields' => [
                    ['name' => 'name', 'label' => 'Stage Name', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true],
                    ['name' => 'color', 'label' => 'Badge Color', 'type' => 'text', 'default' => 'primary'],
                    ['name' => 'sort_order', 'label' => 'Order', 'type' => 'number', 'default' => 1],
                    ['name' => 'requires_consent', 'label' => 'Requires Consent (1/0)', 'type' => 'number', 'default' => 0],
                ],
            ],
            'lead_types' => [
                'title'  => 'Lead Types',
                'table'  => 'lead_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Lead Type', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'lead_sources' => [
                'title'  => 'Lead Sources',
                'table'  => 'lead_sources',
                'fields' => [
                    ['name' => 'name', 'label' => 'Source Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                ],
            ],
            'service_types' => [
                'title'  => 'Service Types',
                'table'  => 'service_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Service Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'tax_types' => [
                'title'  => 'Tax Types',
                'table'  => 'tax_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Tax Type', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                ],
            ],
            'taxes' => [
                'title'  => 'Taxes',
                'table'  => 'taxes',
                'joins'  => [['tax_types', 'tax_types.id = taxes.tax_type_id', 'tax_types.name as parent_name']],
                'fields' => [
                    ['name' => 'tax_type_id', 'label' => 'Tax Type', 'type' => 'select', 'source' => 'tax_types', 'required' => true],
                    ['name' => 'name', 'label' => 'Tax Label', 'type' => 'text', 'required' => true],
                    ['name' => 'rate_percent', 'label' => 'Rate %', 'type' => 'number', 'step' => '0.01', 'default' => '18.00'],
                    ['name' => 'cgst_percent', 'label' => 'CGST %', 'type' => 'number', 'step' => '0.01', 'default' => '9.00'],
                    ['name' => 'sgst_percent', 'label' => 'SGST %', 'type' => 'number', 'step' => '0.01', 'default' => '9.00'],
                ],
            ],
            'payment_types' => [
                'title'  => 'Payment Types',
                'table'  => 'payment_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Payment Mode', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'requires_reference', 'label' => 'Requires Reference (1/0)', 'type' => 'number', 'default' => 1],
                ],
            ],
            'industry_types' => [
                'title'  => 'Industry Types',
                'table'  => 'industry_types',
                'fields' => [
                    ['name' => 'name', 'label' => 'Industry Name', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'expense_categories' => [
                'title'  => 'Expense Categories',
                'table'  => 'expense_categories',
                'fields' => [
                    ['name' => 'name', 'label' => 'Category Name', 'type' => 'text', 'required' => true],
                    ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'text'],
                ],
            ],
            'possession_checklists' => [
                'title'  => 'Possession Checklists',
                'table'  => 'possession_checklists',
                'joins'  => [['property_types', 'property_types.id = possession_checklists.property_type_id', 'property_types.name as parent_name']],
                'fields' => [
                    ['name' => 'property_type_id', 'label' => 'Property Type', 'type' => 'select', 'source' => 'property_types'],
                    ['name' => 'name', 'label' => 'Checklist Name', 'type' => 'text', 'required' => true],
                    ['name' => 'items_json', 'label' => 'Checklist Items (JSON Array)', 'type' => 'text', 'default' => '["Keys Handed Over","Meter Reading Checked"]'],
                ],
            ],
        ];
    }

    public function index(string $type = 'zones')
    {
        $defs = $this->definitions();
        if (! isset($defs[$type])) {
            $type = 'zones';
        }
        $def = $defs[$type];

        // Load select options for dropdown fields
        $sources = [];
        foreach ($def['fields'] as $f) {
            if (($f['type'] ?? '') === 'select' && ! empty($f['source'])) {
                $sources[$f['source']] = $this->db->table($f['source'])->where('is_active', 1)->orderBy('name', 'ASC')->get()->getResultArray();
            }
        }

        // Staff profiles & Channel Partners & Possession Forms quick data
        $staffList = $this->db->table('staff_profiles sp')
            ->select('sp.*, u.full_name, u.email, st.name as staff_type_name, z.name as zone_name, l.name as location_name')
            ->join('users u', 'u.id = sp.user_id')
            ->join('staff_types st', 'st.id = sp.staff_type_id', 'left')
            ->join('zones z', 'z.id = sp.zone_id', 'left')
            ->join('locations l', 'l.id = sp.location_id', 'left')
            ->get()->getResultArray();

        $possessionForms = $this->db->table('possession_forms pf')
            ->select('pf.*, p.property_code, p.title as property_title, c.full_name as customer_name')
            ->join('properties p', 'p.id = pf.property_id')
            ->join('customers c', 'c.id = pf.customer_id', 'left')
            ->orderBy('pf.id', 'DESC')->get()->getResultArray();

        return $this->renderView('admin/masters', [
            'pageTitle'       => 'Master Management',
            'pageSubtitle'    => 'Centralized configuration of zones, locations, property types, taxes, stages & masters',
            'masterTypes'     => $defs,
            'activeType'      => $type,
            'activeDef'       => $def,
            'sources'         => $sources,
            'staffList'       => $staffList,
            'possessionForms' => $possessionForms,
            'zones'           => $this->db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'staffTypes'      => $this->db->table('staff_types')->where('is_active', 1)->get()->getResultArray(),
            'propertiesList'  => $this->db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'customersList'   => $this->db->table('customers')->select('id, customer_code, full_name')->where('deleted_at', null)->get()->getResultArray(),
            'checklistsList'  => $this->db->table('possession_checklists')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listAjax(string $type)
    {
        $defs = $this->definitions();
        if (! isset($defs[$type])) {
            return $this->jsonError('Invalid master type.', 404);
        }
        $def = $defs[$type];
        $builder = $this->db->table($def['table']);
        $select = $def['table'] . '.*';
        if (! empty($def['joins'])) {
            foreach ($def['joins'] as $j) {
                $select .= ', ' . $j[2];
                $builder->join($j[0], $j[1], 'left');
            }
        }
        $builder->select($select);
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $builder->like($def['table'] . '.name', $q);
        }
        $rows = $builder->orderBy($def['table'] . '.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveAjax(string $type)
    {
        $defs = $this->definitions();
        if (! isset($defs[$type])) {
            return $this->jsonError('Invalid master type.', 404);
        }
        $def  = $defs[$type];
        $id   = (int) $this->request->getPost('id');
        $data = [];
        foreach ($def['fields'] as $f) {
            $val = $this->request->getPost($f['name']);
            if (! empty($f['required']) && ($val === null || trim((string) $val) === '')) {
                return $this->jsonError($f['label'] . ' is required.', 422);
            }
            $data[$f['name']] = ($val === '' && empty($f['required'])) ? null : trim((string) $val);
        }
        $now = date('Y-m-d H:i:s');
        $data['updated_at'] = $now;

        try {
            if ($id > 0) {
                $this->db->table($def['table'])->where('id', $id)->update($data);
                log_audit('UPDATE', 'masters', $type, $id, "Updated {$def['title']} record #{$id}");
                return $this->jsonSuccess(['id' => $id], "{$def['title']} updated successfully.");
            }
            $data['is_active']  = 1;
            $data['created_at'] = $now;
            $this->db->table($def['table'])->insert($data);
            $newId = (int) $this->db->insertID();
            log_audit('CREATE', 'masters', $type, $newId, "Created {$def['title']} record #{$newId}");
            return $this->jsonSuccess(['id' => $newId], "{$def['title']} created successfully.", 201);
        } catch (\Throwable $e) {
            return $this->jsonError('Database error: ' . $e->getMessage(), 422);
        }
    }

    public function toggleAjax(string $type, int $id)
    {
        $defs = $this->definitions();
        if (! isset($defs[$type])) {
            return $this->jsonError('Invalid master type.', 404);
        }
        $table = $defs[$type]['table'];
        $row = $this->db->table($table)->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return $this->jsonError('Record not found.', 404);
        }
        $newState = $row['is_active'] ? 0 : 1;
        $this->db->table($table)->where('id', $id)->update(['is_active' => $newState, 'updated_at' => date('Y-m-d H:i:s')]);
        log_audit($newState ? 'ACTIVATE' : 'DEACTIVATE', 'masters', $type, $id, "Toggled status for {$type} #{$id}");
        return $this->jsonSuccess(['is_active' => $newState], $newState ? 'Record activated.' : 'Record deactivated.');
    }

    public function deleteAjax(string $type, int $id)
    {
        $defs = $this->definitions();
        if (! isset($defs[$type])) {
            return $this->jsonError('Invalid master type.', 404);
        }
        $table = $defs[$type]['table'];
        try {
            $this->db->table($table)->where('id', $id)->delete();
            log_audit('DELETE', 'masters', $type, $id, "Deleted {$type} #{$id}");
            return $this->jsonSuccess([], 'Record deleted successfully.');
        } catch (\Throwable $e) {
            return $this->jsonError('Cannot delete record because it is referenced by active records. Deactivate it instead.', 409);
        }
    }

    public function saveStaffAssignment()
    {
        $staffProfileId = (int) $this->request->getPost('staff_profile_id');
        $data = [
            'staff_type_id' => (int) $this->request->getPost('staff_type_id') ?: null,
            'zone_id'       => (int) $this->request->getPost('zone_id') ?: null,
            'location_id'   => (int) $this->request->getPost('location_id') ?: null,
            'designation'   => trim((string) $this->request->getPost('designation')),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        $this->db->table('staff_profiles')->where('id', $staffProfileId)->update($data);
        log_audit('UPDATE', 'masters', 'staff_profile', $staffProfileId, 'Updated staff zone & location assignment');
        return $this->jsonSuccess([], 'Staff zone/location assignment updated.');
    }

    public function savePossessionForm()
    {
        $propertyId = (int) $this->request->getPost('property_id');
        if (! $propertyId) {
            return $this->jsonError('Property is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $code = generate_code('POS-' . date('Y'), 'possession_forms');
        $this->db->table('possession_forms')->insert([
            'form_code'              => $code,
            'property_id'            => $propertyId,
            'customer_id'            => (int) $this->request->getPost('customer_id') ?: null,
            'checklist_id'           => (int) $this->request->getPost('checklist_id') ?: null,
            'handover_date'          => $this->request->getPost('handover_date') ?: date('Y-m-d'),
            'meter_reading_electric' => trim((string) $this->request->getPost('meter_reading_electric')),
            'meter_reading_water'    => trim((string) $this->request->getPost('meter_reading_water')),
            'keys_handed_over'       => (int) ($this->request->getPost('keys_handed_over') ?: 2),
            'remarks'                => trim((string) $this->request->getPost('remarks')),
            'status'                 => 'Completed',
            'signed_by_customer'     => 1,
            'created_by'             => $this->currentUserId(),
            'created_at'             => $now,
            'updated_at'             => $now,
        ]);
        $id = (int) $this->db->insertID();
        log_audit('CREATE', 'masters', 'possession_form', $id, "Created Possession Form {$code}");
        return $this->jsonSuccess(['id' => $id], "Possession Form {$code} saved.");
    }

    /**
     * Dependent Dropdown API used across the entire ERP
     * Supports: locations_by_zone, sub_locations_by_location, sub_property_types, buildings_by_builder, buildings_by_location
     */
    public function dependentOptions()
    {
        $type = (string) $this->request->getGet('type');
        $parentId = (int) $this->request->getGet('parent_id');
        $rows = [];

        switch ($type) {
            case 'locations':
                $rows = $this->db->table('locations')->select('id, name')->where(['zone_id' => $parentId, 'is_active' => 1])->orderBy('name')->get()->getResultArray();
                break;
            case 'sub_locations':
                $rows = $this->db->table('sub_locations')->select('id, name')->where(['location_id' => $parentId, 'is_active' => 1])->orderBy('name')->get()->getResultArray();
                break;
            case 'sub_property_types':
                $rows = $this->db->table('sub_property_types')->select('id, name')->where(['property_type_id' => $parentId, 'is_active' => 1])->orderBy('name')->get()->getResultArray();
                break;
            case 'buildings':
                $rows = $this->db->table('buildings')->select('id, name')->where(['builder_id' => $parentId, 'is_active' => 1])->orderBy('name')->get()->getResultArray();
                break;
            case 'buildings_by_location':
                $rows = $this->db->table('buildings')->select('id, name')->where(['location_id' => $parentId, 'is_active' => 1])->orderBy('name')->get()->getResultArray();
                break;
        }
        return $this->jsonSuccess($rows);
    }
}
