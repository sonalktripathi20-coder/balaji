<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;

class InspectionController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        return $this->renderView('inspections/index', [
            'pageTitle'    => 'Property Inspection Tracker',
            'pageSubtitle' => 'Schedule inspections, assign staff, maintain checklists & upload property photos',
            'properties'   => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'staffUsers'   => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'operations', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $builder = $this->db->table('property_inspections pi')
            ->select('pi.*, p.property_code, p.title as property_title, au.full_name as assigned_name, iu.full_name as inspector_name')
            ->join('properties p', 'p.id = pi.property_id')
            ->join('users au', 'au.id = pi.assigned_to', 'left')
            ->join('users iu', 'iu.id = pi.inspector_id', 'left');
        if ($this->currentRole() === 'staff') {
            $builder->where('pi.assigned_to', $this->currentUserId());
        }
        return $this->jsonSuccess($builder->orderBy('pi.inspection_date', 'DESC')->get()->getResultArray());
    }

    public function saveAjax()
    {
        $id     = (int) $this->request->getPost('id');
        $propId = (int) $this->request->getPost('property_id');
        if (! $propId) {
            return $this->jsonError('Property is required.', 422);
        }

        $photos = [];
        $files  = $this->request->getFileMultiple('photos');
        if ($files) {
            foreach ($files as $file) {
                if ($file && $file->isValid() && ! $file->hasMoved()) {
                    try {
                        $saved = safe_upload($file, 'properties', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
                        if ($saved) {
                            $photos[] = $saved['file_path'];
                        }
                    } catch (\Throwable $e) {
                    }
                }
            }
        }

        $checklist = $this->request->getPost('checklist_items') ?? [];
        $assignedTo = (int) $this->request->getPost('assigned_to') ?: $this->currentUserId();
        $data = [
            'property_id'          => $propId,
            'inspector_id'         => $this->currentUserId(),
            'assigned_to'          => $assignedTo,
            'inspection_date'      => $this->request->getPost('inspection_date') ?: date('Y-m-d'),
            'condition_rating'     => (string) ($this->request->getPost('condition_rating') ?: 'Good'),
            'status'               => (string) ($this->request->getPost('status') ?: 'Scheduled'),
            'summary'              => trim((string) $this->request->getPost('summary')) ?: 'Scheduled property inspection',
            'issues_found'         => trim((string) $this->request->getPost('issues_found')) ?: null,
            'checklist_json'       => json_encode(array_values($checklist)),
            'next_inspection_date' => $this->request->getPost('next_inspection_date') ?: null,
        ];
        if (! empty($photos)) {
            $data['photos_json'] = json_encode($photos);
        }

        if ($id > 0) {
            $this->db->table('property_inspections')->where('id', $id)->update($data);
            log_audit('UPDATE', 'inspections', 'property_inspection', $id, "Updated inspection #{$id} ({$data['status']})");
            return $this->jsonSuccess(['id' => $id], 'Inspection updated.');
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->table('property_inspections')->insert($data);
        $newId = (int) $this->db->insertID();
        push_notification($assignedTo, 'Property Inspection Scheduled', "Inspection assigned for property #{$propId} on {$data['inspection_date']}.", 'Task', 'inspection', $newId, '/inspections');
        log_audit('CREATE', 'inspections', 'property_inspection', $newId, "Scheduled inspection #{$newId} for property #{$propId}");
        return $this->jsonSuccess(['id' => $newId], 'Inspection scheduled.', 201);
    }
}
