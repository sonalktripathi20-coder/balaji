<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;

class PortalActionsController extends BaseController
{
    public function requestRenewal(int $agreementId)
    {
        $tenantId = $this->getLinkedTenantId();
        $ag = $this->db->table('agreements')->where('id', $agreementId)->get()->getRowArray();
        if (! $ag || (int) $ag['tenant_id'] !== (int) $tenantId) {
            return $this->jsonError('Unauthorized agreement access.', 403);
        }
        push_notification(4, "Renewal Request: {$ag['agreement_code']}", "Tenant requested renewal for agreement {$ag['agreement_code']}.", 'Info', 'agreement', $agreementId, '/agreements');
        push_notification(1, "Renewal Request: {$ag['agreement_code']}", "Tenant requested renewal for agreement {$ag['agreement_code']}.", 'Info', 'agreement', $agreementId, '/agreements');
        log_audit('RENEWAL_REQUEST', 'agreements', 'agreement', $agreementId, "Tenant requested renewal of {$ag['agreement_code']}");
        return $this->jsonSuccess([], 'Renewal request sent to Balaji Realty Operations team.');
    }
}
