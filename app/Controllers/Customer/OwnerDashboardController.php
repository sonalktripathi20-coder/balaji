<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;

class OwnerDashboardController extends BaseController
{
    public function index()
    {
        $ownerId = $this->getLinkedOwnerId();
        $db = $this->db;

        $properties = $ownerId ? $db->table('properties p')
            ->select('p.*, l.name as location_name, pt.name as property_type_name')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->where(['p.owner_id' => $ownerId, 'p.deleted_at' => null])
            ->get()->getResultArray() : [];

        $agreements = $ownerId ? $db->table('agreements a')
            ->select('a.*, p.property_code, p.title as property_title, c.full_name as tenant_name, c.mobile as tenant_mobile')
            ->join('properties p', 'p.id = a.property_id')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->join('customers c', 'c.id = t.customer_id', 'left')
            ->where('a.owner_id', $ownerId)
            ->orderBy('a.id', 'DESC')->get()->getResultArray() : [];

        $invoices = $ownerId ? $db->table('invoices i')
            ->select('i.*, p.property_code')
            ->join('properties p', 'p.id = i.property_id', 'left')
            ->where('i.owner_id', $ownerId)
            ->orderBy('i.issue_date', 'DESC')->get()->getResultArray() : [];

        $expenses = $ownerId ? $db->table('expenses e')
            ->select('e.*, p.property_code, ec.name as category_name')
            ->join('properties p', 'p.id = e.property_id')
            ->join('expense_categories ec', 'ec.id = e.expense_category_id', 'left')
            ->where('p.owner_id', $ownerId)
            ->orderBy('e.expense_date', 'DESC')->get()->getResultArray() : [];

        $documents = [];
        if ($ownerId && ! empty($properties)) {
            $propIds = array_column($properties, 'id');
            $documents = $db->table('property_documents pd')
                ->select('pd.*, p.property_code')
                ->join('properties p', 'p.id = pd.property_id')
                ->whereIn('pd.property_id', $propIds)
                ->get()->getResultArray();
        }

        return $this->renderView('customer/owner_dashboard', [
            'pageTitle'  => 'Property Owner Portal',
            'pageSubtitle' => 'Authorized portfolio, rental income, agreements & expenses',
            'properties' => $properties,
            'agreements' => $agreements,
            'invoices'   => $invoices,
            'expenses'   => $expenses,
            'documents'  => $documents,
        ]);
    }
}
