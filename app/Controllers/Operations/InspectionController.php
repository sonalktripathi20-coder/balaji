<?php

namespace App\Controllers\Operations;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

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
        return $this->jsonSuccess($builder->orderBy('pi.inspection_date', 'DESC')->orderBy('pi.id', 'DESC')->get()->getResultArray());
    }

    public function saveAjax()
    {
        $id     = (int) $this->request->getPost('id');
        $propId = (int) $this->request->getPost('property_id');
        if (! $propId) {
            return $this->jsonError('Property is required.', 422);
        }

        $inspDate = $this->request->getPost('inspection_date') ?: date('Y-m-d');
        if ($id === 0) {
            $dup = $this->db->table('property_inspections')
                ->where(['property_id' => $propId, 'inspection_date' => $inspDate, 'is_reinspection' => 0])
                ->whereIn('status', ['Scheduled', 'In Progress'])
                ->get()->getRowArray();
            if ($dup) {
                return $this->jsonError("Duplicate Inspection Blocked: An inspection (#{$dup['id']}) is already scheduled for this property on {$inspDate}.", 422);
            }
        }

        $existingPhotos = [];
        if ($id > 0) {
            $existing = $this->db->table('property_inspections')->where('id', $id)->get()->getRowArray();
            if (! $existing) {
                return $this->jsonError('Inspection not found.', 404);
            }
            $existingPhotos = json_decode((string) ($existing['photos_json'] ?? '[]'), true) ?: [];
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
        $mergedPhotos = array_values(array_unique(array_merge($existingPhotos, $photos)));

        $rawChecklist = $this->request->getPost('checklist_items');
        if (is_string($rawChecklist)) {
            $checklist = $rawChecklist !== '' ? [$rawChecklist] : [];
        } elseif (is_array($rawChecklist)) {
            $checklist = array_values($rawChecklist);
        } else {
            $checklist = [];
        }
        $assignedTo = (int) $this->request->getPost('assigned_to') ?: $this->currentUserId();
        $data = [
            'property_id'          => $propId,
            'inspector_id'         => $this->currentUserId(),
            'assigned_to'          => $assignedTo,
            'inspection_date'      => $inspDate,
            'condition_rating'     => (string) ($this->request->getPost('condition_rating') ?: 'Good'),
            'status'               => (string) ($this->request->getPost('status') ?: 'Scheduled'),
            'summary'              => trim((string) $this->request->getPost('summary')) ?: 'Scheduled property inspection',
            'issues_found'         => trim((string) $this->request->getPost('issues_found')) ?: null,
            'checklist_json'       => json_encode($checklist),
            'next_inspection_date' => $this->request->getPost('next_inspection_date') ?: null,
        ];
        if (! empty($mergedPhotos)) {
            $data['photos_json'] = json_encode($mergedPhotos);
        }

        if ($id > 0) {
            $this->db->table('property_inspections')->where('id', $id)->update($data);
            log_audit('UPDATE', 'inspections', 'property_inspection', $id, "Updated inspection #{$id} ({$data['status']})");
            return $this->jsonSuccess(['id' => $id], 'Inspection updated.');
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->table('property_inspections')->insert($data);
        $newId = (int) $this->db->insertID();
        push_notification($assignedTo, 'Property Inspection Scheduled', "Inspection assigned for property #{$propId} on {$inspDate}.", 'Task', 'inspection', $newId, '/inspections');
        log_audit('CREATE', 'inspections', 'property_inspection', $newId, "Scheduled inspection #{$newId} for property #{$propId}");
        return $this->jsonSuccess(['id' => $newId], 'Inspection scheduled.', 201);
    }

    public function reinspectionAjax(int $id)
    {
        $orig = $this->db->table('property_inspections')->where('id', $id)->get()->getRowArray();
        if (! $orig) {
            return $this->jsonError('Original inspection record not found.', 404);
        }
        $reason = trim((string) $this->request->getPost('reinspection_reason'));
        if ($reason === '') {
            return $this->jsonError('Reinspection reason is required.', 422);
        }
        $assignedTo = (int) $this->request->getPost('assigned_to') ?: (int) ($orig['assigned_to'] ?: $this->currentUserId());
        $date       = $this->request->getPost('inspection_date') ?: date('Y-m-d', strtotime('+2 days'));

        $this->db->table('property_inspections')->insert([
            'property_id'          => (int) $orig['property_id'],
            'inspector_id'         => $this->currentUserId(),
            'assigned_to'          => $assignedTo,
            'parent_inspection_id' => $id,
            'is_reinspection'      => 1,
            'reinspection_reason'  => $reason,
            'inspection_date'      => $date,
            'condition_rating'     => 'Fair',
            'status'               => 'Scheduled',
            'summary'              => "Reinspection triggered from #{$id}: {$reason}",
            'checklist_json'       => $orig['checklist_json'],
            'created_at'           => date('Y-m-d H:i:s'),
        ]);
        $newId = (int) $this->db->insertID();
        push_notification($assignedTo, "Reinspection Scheduled #{$newId}", "Reinspection assigned for property #{$orig['property_id']} on {$date}: {$reason}", 'Warning', 'inspection', $newId, '/inspections');
        log_audit('REINSPECT', 'inspections', 'property_inspection', $newId, "Scheduled reinspection #{$newId} (parent #{$id}): {$reason}");
        return $this->jsonSuccess(['id' => $newId], "Reinspection #{$newId} scheduled.", 201);
    }

    public function reportPdf(int $id)
    {
        $insp = $this->db->table('property_inspections pi')
            ->select('pi.*, p.property_code, p.title as property_title, au.full_name as assigned_name, iu.full_name as inspector_name')
            ->join('properties p', 'p.id = pi.property_id')
            ->join('users au', 'au.id = pi.assigned_to', 'left')
            ->join('users iu', 'iu.id = pi.inspector_id', 'left')
            ->where('pi.id', $id)->get()->getRowArray();
        if (! $insp) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Inspection report not found');
        }
        $checklist = json_decode((string) ($insp['checklist_json'] ?? '[]'), true) ?: [];
        $photos    = json_decode((string) ($insp['photos_json'] ?? '[]'), true) ?: [];
        $html      = view('pdf/inspection_report', [
            'insp'        => $insp,
            'checklist'   => $checklist,
            'photos'      => $photos,
            'companyName' => get_setting('company_name', 'Balaji Realty'),
        ]);
        return (new ExportService())->streamPdf($html, 'Inspection_Report_' . $id . '.pdf');
    }
}
