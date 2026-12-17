<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;

class TenantDashboardController extends BaseController
{
    public function index()
    {
        $tenantId = $this->getLinkedTenantId();
        $db = $this->db;

        $agreements = $tenantId ? $db->table('agreements a')
            ->select('a.*, p.property_code, p.title as property_title, p.bhk, p.carpet_area, l.name as location_name, oc.full_name as owner_name')
            ->join('properties p', 'p.id = a.property_id')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('owners o', 'o.id = a.owner_id', 'left')
            ->join('customers oc', 'oc.id = o.customer_id', 'left')
            ->where('a.tenant_id', $tenantId)
            ->orderBy('a.id', 'DESC')->get()->getResultArray() : [];

        $invoices = $tenantId ? $db->table('invoices i')
            ->select('i.*, p.property_code')
            ->join('properties p', 'p.id = i.property_id', 'left')
            ->where('i.tenant_id', $tenantId)
            ->orderBy('i.due_date', 'DESC')->get()->getResultArray() : [];

        $payments = $tenantId ? $db->table('payments pm')
            ->select('pm.*, i.invoice_number, pt.name as payment_mode')
            ->join('invoices i', 'i.id = pm.invoice_id')
            ->join('payment_types pt', 'pt.id = pm.payment_type_id', 'left')
            ->where('i.tenant_id', $tenantId)
            ->orderBy('pm.payment_date', 'DESC')->get()->getResultArray() : [];

        $maintenance = $tenantId ? $db->table('maintenance_requests mr')
            ->select('mr.*, p.property_code, p.title as property_title')
            ->join('properties p', 'p.id = mr.property_id')
            ->where('mr.tenant_id', $tenantId)
            ->orderBy('mr.id', 'DESC')->get()->getResultArray() : [];

        return $this->renderView('customer/tenant_dashboard', [
            'pageTitle'    => 'Tenant Portal',
            'pageSubtitle' => 'Your rented home, agreement expiry, rent dues & maintenance',
            'agreements'   => $agreements,
            'invoices'     => $invoices,
            'payments'     => $payments,
            'maintenance'  => $maintenance,
        ]);
    }
}
