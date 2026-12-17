<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;

/**
 * Customer-facing Self-Service Portal for verified Property Owners and Tenants.
 * Serves both roles securely without creating extra main ERP dashboards.
 */
class PortalController extends BaseController
{
    public function index()
    {
        $role = $this->currentRole();
        $db   = $this->db;
        $uid  = $this->currentUserId();

        $ownerId  = $this->getLinkedOwnerId();
        $tenantId = $this->getLinkedTenantId();

        if ($role === 'owner' && ! $ownerId) {
            return $this->denyAccess('Verified Owner account required.');
        }
        if ($role === 'tenant' && ! $tenantId) {
            return $this->denyAccess('Verified Tenant account required.');
        }

        $isOwner  = ($role === 'owner');
        $isTenant = ($role === 'tenant');

        $properties = [];
        $documents  = [];
        $agreements = [];
        $invoices   = [];
        $payments   = [];
        $maintenance = [];

        if ($isOwner || (is_super_admin() && $this->request->getGet('as') === 'owner')) {
            $oid = $ownerId ?? 1;
            $properties = $db->table('properties p')
                ->select('p.*, l.name as location_name, pt.name as property_type_name')
                ->join('locations l', 'l.id = p.location_id', 'left')
                ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
                ->where(['p.owner_id' => $oid, 'p.deleted_at' => null])
                ->get()->getResultArray();

            if (! empty($properties)) {
                $documents = $db->table('property_documents pd')
                    ->select('pd.*, p.property_code, dt.name as doc_type_name')
                    ->join('properties p', 'p.id = pd.property_id')
                    ->join('document_types dt', 'dt.id = pd.document_type_id', 'left')
                    ->whereIn('pd.property_id', array_column($properties, 'id'))
                    ->get()->getResultArray();
            }

            $agreements = $db->table('agreements a')
                ->select('a.*, p.property_code, p.title as property_title, c.full_name as tenant_name, c.mobile as tenant_mobile')
                ->join('properties p', 'p.id = a.property_id')
                ->join('tenants t', 't.id = a.tenant_id', 'left')
                ->join('customers c', 'c.id = t.customer_id', 'left')
                ->where('a.owner_id', $oid)->orderBy('a.id', 'DESC')->get()->getResultArray();

            $invoices = $db->table('invoices i')
                ->select('i.*, p.property_code')
                ->join('properties p', 'p.id = i.property_id', 'left')
                ->where('i.owner_id', $oid)->orderBy('i.issue_date', 'DESC')->get()->getResultArray();

            $payments = $db->table('payments pm')
                ->select('pm.*, i.invoice_number, pt.name as payment_mode')
                ->join('invoices i', 'i.id = pm.invoice_id')
                ->join('payment_types pt', 'pt.id = pm.payment_type_id', 'left')
                ->where('i.owner_id', $oid)->orderBy('pm.payment_date', 'DESC')->get()->getResultArray();

            $maintenance = $db->table('maintenance_requests mr')
                ->select('mr.*, p.property_code, p.title as property_title')
                ->join('properties p', 'p.id = mr.property_id')
                ->where('mr.owner_id', $oid)->orderBy('mr.id', 'DESC')->get()->getResultArray();
        } else {
            $tid = $tenantId ?? 1;
            $agreements = $db->table('agreements a')
                ->select('a.*, p.property_code, p.title as property_title, p.bhk, p.carpet_area, l.name as location_name, oc.full_name as owner_name')
                ->join('properties p', 'p.id = a.property_id')
                ->join('locations l', 'l.id = p.location_id', 'left')
                ->join('owners o', 'o.id = a.owner_id', 'left')
                ->join('customers oc', 'oc.id = o.customer_id', 'left')
                ->where('a.tenant_id', $tid)->orderBy('a.id', 'DESC')->get()->getResultArray();

            $propIds = array_column($agreements, 'property_id');
            if (! empty($propIds)) {
                $properties = $db->table('properties p')
                    ->select('p.*, l.name as location_name, pt.name as property_type_name')
                    ->join('locations l', 'l.id = p.location_id', 'left')
                    ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
                    ->whereIn('p.id', $propIds)->get()->getResultArray();

                $documents = $db->table('property_documents pd')
                    ->select('pd.*, p.property_code, dt.name as doc_type_name')
                    ->join('properties p', 'p.id = pd.property_id')
                    ->join('document_types dt', 'dt.id = pd.document_type_id', 'left')
                    ->whereIn('pd.property_id', $propIds)->where('pd.status', 'Verified')
                    ->get()->getResultArray();
            }

            $invoices = $db->table('invoices i')
                ->select('i.*, p.property_code')
                ->join('properties p', 'p.id = i.property_id', 'left')
                ->where('i.tenant_id', $tid)->orderBy('i.due_date', 'DESC')->get()->getResultArray();

            $payments = $db->table('payments pm')
                ->select('pm.*, i.invoice_number, pt.name as payment_mode')
                ->join('invoices i', 'i.id = pm.invoice_id')
                ->join('payment_types pt', 'pt.id = pm.payment_type_id', 'left')
                ->where('i.tenant_id', $tid)->orderBy('pm.payment_date', 'DESC')->get()->getResultArray();

            $maintenance = $db->table('maintenance_requests mr')
                ->select('mr.*, p.property_code, p.title as property_title')
                ->join('properties p', 'p.id = mr.property_id')
                ->where('mr.tenant_id', $tid)->orderBy('mr.id', 'DESC')->get()->getResultArray();
        }

        $notifications = $db->table('notifications')
            ->where('user_id', $uid)
            ->orderBy('id', 'DESC')->limit(10)->get()->getResultArray();

        return view('portal/index', [
            'authUser'      => current_user(),
            'companyName'   => get_setting('company_name', 'Balaji Realty'),
            'portalMode'    => ($isOwner || (is_super_admin() && $this->request->getGet('as') === 'owner')) ? 'owner' : 'tenant',
            'properties'    => $properties,
            'documents'     => $documents,
            'agreements'    => $agreements,
            'invoices'      => $invoices,
            'payments'      => $payments,
            'maintenance'   => $maintenance,
            'notifications' => $notifications,
        ]);
    }
}
