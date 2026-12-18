<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ExportService;

class FinanceController extends BaseController
{
    public function invoices()
    {
        $db = $this->db;
        return $this->renderView('invoices/index', [
            'pageTitle'    => 'Invoices & Payments',
            'pageSubtitle' => 'Financial year billing, backend GST calculation, partial/advance payments & PDF receipts',
            'customers'    => $db->table('customers')->select('id, customer_code, full_name')->where('deleted_at', null)->get()->getResultArray(),
            'properties'   => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'deals'        => $db->table('deals')->select('id, deal_code')->get()->getResultArray(),
            'agreements'   => $db->table('agreements')->select('id, agreement_code')->get()->getResultArray(),
            'taxes'        => $db->table('taxes')->where('is_active', 1)->get()->getResultArray(),
            'paymentTypes' => $db->table('payment_types')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function listInvoicesAjax()
    {
        $builder = $this->db->table('invoices i')
            ->select('i.*, c.full_name as customer_name, p.property_code, t.name as tax_name')
            ->join('customers c', 'c.id = i.customer_id')
            ->join('properties p', 'p.id = i.property_id', 'left')
            ->join('taxes t', 't.id = i.tax_id', 'left');

        if ($status = trim((string) $this->request->getGet('status'))) {
            $builder->where('i.status', $status);
        }
        if ($cat = trim((string) $this->request->getGet('category'))) {
            $builder->where('i.category', $cat);
        }
        $rows = $builder->orderBy('i.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveInvoiceAjax()
    {
        if (! has_permission('invoices.create')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $customerId = (int) $this->request->getPost('customer_id');
        if (! $customerId) {
            return $this->jsonError('Customer is required.', 422);
        }

        // Backend financial calculations (never trust client totals)
        $descArr = $this->request->getPost('item_desc') ?? [];
        $qtyArr  = $this->request->getPost('item_qty') ?? [];
        $rateArr = $this->request->getPost('item_rate') ?? [];
        if (! is_array($descArr) || empty($descArr)) {
            return $this->jsonError('At least one invoice line item is required.', 422);
        }

        $taxId = (int) $this->request->getPost('tax_id') ?: null;
        $taxRow = $taxId ? $this->db->table('taxes')->where('id', $taxId)->get()->getRowArray() : null;
        $taxPct = (float) ($taxRow['rate_percent'] ?? 0);

        $subtotal = 0.0;
        $items    = [];
        foreach ($descArr as $idx => $desc) {
            $d = trim((string) $desc);
            $q = max(0.01, (float) ($qtyArr[$idx] ?? 1));
            $r = max(0, (float) ($rateArr[$idx] ?? 0));
            if ($d === '' || $r <= 0) {
                continue;
            }
            $base = round($q * $r, 2);
            $subtotal += $base;
            $items[] = [
                'description' => $d,
                'hsn_sac'     => '997222',
                'quantity'    => $q,
                'unit_price'  => $r,
                'discount'    => 0,
                'tax_percent' => $taxPct,
                'tax_amount'  => round($base * ($taxPct / 100), 2),
                'line_total'  => round($base + ($base * ($taxPct / 100)), 2),
                'created_at'  => date('Y-m-d H:i:s'),
            ];
        }
        if (empty($items)) {
            return $this->jsonError('Valid line items with positive amount are required.', 422);
        }

        $discount = max(0, (float) $this->request->getPost('discount_amount'));
        $lateFee  = max(0, (float) $this->request->getPost('late_fee_amount'));
        $taxable  = max(0, $subtotal - $discount);
        $taxAmt   = round($taxable * ($taxPct / 100), 2);
        $total    = round($taxable + $taxAmt + $lateFee, 2);

        $fy     = (string) get_setting('financial_year', '2026-27');
        $prefix = (string) get_setting('invoice_prefix', 'BR');
        $fyCode = str_replace('20', '', substr($fy, 0, 4)) . '-' . substr($fy, -2);
        $nextId = ((int) ($this->db->table('invoices')->select('MAX(id) as m')->get()->getRow()->m ?? 0)) + 1;
        $invNo  = $prefix . '/' . $fyCode . '/' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        $now    = date('Y-m-d H:i:s');

        $dueDate    = $this->request->getPost('due_date') ?: date('Y-m-d', strtotime('+10 days'));
        $status     = strtotime($dueDate) < strtotime(date('Y-m-d')) ? 'Overdue' : 'Pending';
        $propId     = (int) $this->request->getPost('property_id') ?: null;
        $agId       = (int) $this->request->getPost('agreement_id') ?: null;

        // Automatically link owner_id and tenant_id so Invoices appear in Owner/Tenant Self-Service Portal
        $ownerId  = null;
        $tenantId = null;
        if ($agId) {
            $ag = $this->db->table('agreements')->select('owner_id, tenant_id, property_id')->where('id', $agId)->get()->getRowArray();
            if ($ag) {
                $ownerId  = $ag['owner_id'] ? (int) $ag['owner_id'] : null;
                $tenantId = $ag['tenant_id'] ? (int) $ag['tenant_id'] : null;
                $propId   = $propId ?: ($ag['property_id'] ? (int) $ag['property_id'] : null);
            }
        }
        if (! $ownerId && $propId) {
            $propRow = $this->db->table('properties')->select('owner_id')->where('id', $propId)->get()->getRowArray();
            $ownerId = ! empty($propRow['owner_id']) ? (int) $propRow['owner_id'] : null;
        }
        if (! $ownerId) {
            $ownRow = $this->db->table('owners')->select('id')->where('customer_id', $customerId)->get()->getRowArray();
            $ownerId = ! empty($ownRow['id']) ? (int) $ownRow['id'] : null;
        }
        if (! $tenantId) {
            $tenRow = $this->db->table('tenants')->select('id')->where('customer_id', $customerId)->get()->getRowArray();
            $tenantId = ! empty($tenRow['id']) ? (int) $tenRow['id'] : null;
        }

        $this->db->table('invoices')->insert([
            'invoice_number'  => $invNo,
            'financial_year'  => $fy,
            'category'        => (string) ($this->request->getPost('category') ?: 'Rental Invoice'),
            'deal_id'         => (int) $this->request->getPost('deal_id') ?: null,
            'agreement_id'    => $agId,
            'property_id'     => $propId,
            'customer_id'     => $customerId,
            'owner_id'        => $ownerId,
            'tenant_id'       => $tenantId,
            'issue_date'      => $this->request->getPost('issue_date') ?: date('Y-m-d'),
            'due_date'        => $dueDate,
            'subtotal'        => $subtotal,
            'discount_amount' => $discount,
            'tax_id'          => $taxId,
            'tax_percent'     => $taxPct,
            'tax_amount'      => $taxAmt,
            'late_fee_amount' => $lateFee,
            'total_amount'    => $total,
            'paid_amount'     => 0,
            'balance_amount'  => $total,
            'status'          => $status,
            'notes'           => trim((string) $this->request->getPost('notes')) ?: null,
            'created_by'      => $this->currentUserId(),
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);
        $invId = (int) $this->db->insertID();
        foreach ($items as &$it) {
            $it['invoice_id'] = $invId;
        }
        $this->db->table('invoice_items')->insertBatch($items);

        log_audit('CREATE', 'invoices', 'invoice', $invId, "Generated invoice {$invNo} for " . format_inr($total));
        return $this->jsonSuccess(['id' => $invId, 'invoice_number' => $invNo], "Invoice {$invNo} created (" . format_inr($total) . ").", 201);
    }

    public function recordPaymentAjax()
    {
        if (! has_permission('payments.record')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $invoiceId = (int) $this->request->getPost('invoice_id');
        $amount    = (float) $this->request->getPost('amount');
        $isRefund  = (int) $this->request->getPost('is_refund') === 1 ? 1 : 0;

        $inv = $this->db->table('invoices')->where('id', $invoiceId)->get()->getRowArray();
        if (! $inv) {
            return $this->jsonError('Invoice not found.', 404);
        }
        if ($inv['status'] === 'Cancelled') {
            return $this->jsonError('Cannot record payment against a Cancelled invoice.', 422);
        }
        if ($amount <= 0) {
            return $this->jsonError('Payment amount must be greater than zero.', 422);
        }
        if (! $isRefund && $amount > ((float) $inv['balance_amount'] + 0.01)) {
            return $this->jsonError('Payment exceeds outstanding invoice balance (' . format_inr($inv['balance_amount']) . ').', 422);
        }
        $ref = trim((string) $this->request->getPost('reference_number')) ?: null;
        if ($ref !== null) {
            $dupPay = $this->db->table('payments')->where('reference_number', $ref)->get()->getRowArray();
            if ($dupPay) {
                return $this->jsonError("Duplicate Payment Reference Blocked: '{$ref}' is already recorded on receipt {$dupPay['receipt_number']}.", 422);
            }
        }

        $now = date('Y-m-d H:i:s');
        $rcptNo = generate_code('RCPT-' . date('Y'), 'payments', 'receipt_number', 4);
        $this->db->table('payments')->insert([
            'receipt_number'        => $rcptNo,
            'invoice_id'            => $invoiceId,
            'customer_id'           => $inv['customer_id'],
            'payment_type_id'       => (int) $this->request->getPost('payment_type_id') ?: null,
            'payment_date'          => $this->request->getPost('payment_date') ?: date('Y-m-d'),
            'amount'                => $amount,
            'is_advance'            => (int) $this->request->getPost('is_advance') === 1 ? 1 : 0,
            'is_refund'             => $isRefund,
            'reference_number'      => $ref,
            'bank_name'             => trim((string) $this->request->getPost('bank_name')) ?: null,
            'reconciliation_status' => 'Unreconciled',
            'notes'                 => trim((string) $this->request->getPost('notes')) ?: null,
            'recorded_by'           => $this->currentUserId(),
            'created_at'            => $now,
            'updated_at'            => $now,
        ]);
        $payId = (int) $this->db->insertID();

        if ($isRefund) {
            $newPaid = max(0, round((float) $inv['paid_amount'] - $amount, 2));
            $newBal  = round((float) $inv['total_amount'] - $newPaid, 2);
            $newStat = $newPaid == 0 ? 'Refunded' : 'Partially Paid';
        } else {
            $newPaid = round((float) $inv['paid_amount'] + $amount, 2);
            $newBal  = max(0, round((float) $inv['total_amount'] - $newPaid, 2));
            $newStat = $newBal <= 0 ? 'Paid' : 'Partially Paid';
        }

        $this->db->table('invoices')->where('id', $invoiceId)->update([
            'paid_amount'    => $newPaid,
            'balance_amount' => $newBal,
            'status'         => $newStat,
            'updated_at'     => $now,
        ]);
        log_audit($isRefund ? 'REFUND' : 'PAYMENT', 'payments', 'payment', $payId, "Recorded {$rcptNo} (" . format_inr($amount) . ") against {$inv['invoice_number']}");
        return $this->jsonSuccess(['id' => $payId, 'receipt_number' => $rcptNo], "Receipt {$rcptNo} recorded.");
    }

    public function listPaymentsAjax()
    {
        $rows = $this->db->table('payments pm')
            ->select('pm.*, i.invoice_number, c.full_name as customer_name, pt.name as payment_mode')
            ->join('invoices i', 'i.id = pm.invoice_id')
            ->join('customers c', 'c.id = pm.customer_id')
            ->join('payment_types pt', 'pt.id = pm.payment_type_id', 'left')
            ->orderBy('pm.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function invoicePdf(int $id)
    {
        $inv = $this->db->table('invoices i')
            ->select('i.*, c.full_name as customer_name, c.address as customer_address, c.mobile as customer_mobile, c.pan_number, p.property_code, p.title as property_title')
            ->join('customers c', 'c.id = i.customer_id')
            ->join('properties p', 'p.id = i.property_id', 'left')
            ->where('i.id', $id)->get()->getRowArray();
        if (! $inv) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice not found');
        }
        if ($this->currentRole() === 'owner' && (int) $inv['owner_id'] !== (int) $this->getLinkedOwnerId()) {
            return $this->denyAccess('Access denied to this invoice.');
        }
        if ($this->currentRole() === 'tenant' && (int) $inv['tenant_id'] !== (int) $this->getLinkedTenantId()) {
            return $this->denyAccess('Access denied to this invoice.');
        }
        $items = $this->db->table('invoice_items')->where('invoice_id', $id)->get()->getResultArray();
        $html = view('pdf/invoice', [
            'inv'         => $inv,
            'items'       => $items,
            'companyName' => get_setting('company_name', 'Balaji Realty'),
            'companyAddr' => get_setting('company_address', ''),
            'companyGst'  => get_setting('company_gstin', ''),
        ]);
        return (new ExportService())->streamPdf($html, str_replace('/', '-', $inv['invoice_number']) . '.pdf');
    }

    public function receiptPdf(int $id)
    {
        $pm = $this->db->table('payments pm')
            ->select('pm.*, i.invoice_number, i.total_amount, i.balance_amount, i.owner_id, i.tenant_id, c.full_name as customer_name, pt.name as payment_mode')
            ->join('invoices i', 'i.id = pm.invoice_id')
            ->join('customers c', 'c.id = pm.customer_id')
            ->join('payment_types pt', 'pt.id = pm.payment_type_id', 'left')
            ->where('pm.id', $id)->get()->getRowArray();
        if (! $pm) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Receipt not found');
        }
        if ($this->currentRole() === 'owner' && (int) $pm['owner_id'] !== (int) $this->getLinkedOwnerId()) {
            return $this->denyAccess('Access denied to this receipt.');
        }
        if ($this->currentRole() === 'tenant' && (int) $pm['tenant_id'] !== (int) $this->getLinkedTenantId()) {
            return $this->denyAccess('Access denied to this receipt.');
        }
        $html = view('pdf/receipt', ['pm' => $pm, 'companyName' => get_setting('company_name', 'Balaji Realty')]);
        return (new ExportService())->streamPdf($html, $pm['receipt_number'] . '.pdf');
    }

    // EXPENSE MANAGEMENT
    public function expenses()
    {
        return $this->renderView('expenses/index', [
            'pageTitle'    => 'Expense Management',
            'pageSubtitle' => 'Property & business operational expenses with bill uploads & approval workflow',
            'categories'   => $this->db->table('expense_categories')->where('is_active', 1)->get()->getResultArray(),
            'properties'   => $this->db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'customers'    => $this->db->table('customers')->select('id, customer_code, full_name')->where('deleted_at', null)->get()->getResultArray(),
        ]);
    }

    public function listExpensesAjax()
    {
        $rows = $this->db->table('expenses e')
            ->select('e.*, ec.name as category_name, p.property_code, c.full_name as customer_name')
            ->join('expense_categories ec', 'ec.id = e.expense_category_id', 'left')
            ->join('properties p', 'p.id = e.property_id', 'left')
            ->join('customers c', 'c.id = e.customer_id', 'left')
            ->orderBy('e.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveExpenseAjax()
    {
        if (! has_permission('expenses.create')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $amount = (float) $this->request->getPost('amount');
        $title  = trim((string) $this->request->getPost('title'));
        if ($title === '' || $amount <= 0) {
            return $this->jsonError('Title and positive amount are required.', 422);
        }

        $billPath = null;
        try {
            $file = $this->request->getFile('bill_file');
            if ($file && $file->isValid()) {
                $saved = safe_upload($file, 'expenses', ['pdf', 'jpg', 'jpeg', 'png']);
                $billPath = $saved['file_path'] ?? null;
            }
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }

        $now = date('Y-m-d H:i:s');
        $threshold = (float) get_setting('expense_approval_threshold', 10000);
        $autoApprove = ($amount <= $threshold || is_super_admin());

        $code = generate_code('EXP-' . date('Y'), 'expenses', 'expense_code', 3);
        $this->db->table('expenses')->insert([
            'expense_code'        => $code,
            'expense_category_id' => (int) $this->request->getPost('expense_category_id') ?: null,
            'property_id'         => (int) $this->request->getPost('property_id') ?: null,
            'customer_id'         => (int) $this->request->getPost('customer_id') ?: null,
            'title'               => $title,
            'description'         => trim((string) $this->request->getPost('description')) ?: null,
            'amount'              => $amount,
            'expense_date'        => $this->request->getPost('expense_date') ?: date('Y-m-d'),
            'vendor_name'         => trim((string) $this->request->getPost('vendor_name')) ?: null,
            'vendor_mobile'       => trim((string) $this->request->getPost('vendor_mobile')) ?: null,
            'bill_file_path'      => $billPath,
            'payment_status'      => (string) ($this->request->getPost('payment_status') ?: 'Paid'),
            'approval_status'     => $autoApprove ? 'Approved' : 'Pending',
            'approved_by'         => $autoApprove ? $this->currentUserId() : null,
            'approved_at'         => $autoApprove ? $now : null,
            'created_by'          => $this->currentUserId(),
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);
        $id = (int) $this->db->insertID();
        log_audit('CREATE', 'expenses', 'expense', $id, "Logged expense {$code} (" . format_inr($amount) . ")");
        return $this->jsonSuccess(['id' => $id], "Expense {$code} saved.");
    }

    public function reconcilePaymentAjax(int $id)
    {
        if (! has_permission('payments.record') && ! in_array($this->currentRole(), ['super_admin', 'operations'], true)) {
            return $this->jsonError('Forbidden.', 403);
        }
        $pm = $this->db->table('payments')->where('id', $id)->get()->getRowArray();
        if (! $pm) {
            return $this->jsonError('Payment receipt not found.', 404);
        }
        if ((int) ($pm['recorded_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: Payment reconciliation must be verified by another authorized user.', 403);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('payments')->where('id', $id)->update([
            'reconciliation_status' => 'Reconciled',
            'reconciled_by'         => $this->currentUserId(),
            'reconciled_at'         => $now,
            'updated_at'            => $now,
        ]);
        log_audit('RECONCILE_PAYMENT', 'payments', 'payment', $id, "Reconciled receipt {$pm['receipt_number']}");
        return $this->jsonSuccess([], "Receipt {$pm['receipt_number']} reconciled.");
    }

    public function cancelInvoiceAjax(int $id)
    {
        if (! in_array($this->currentRole(), ['super_admin', 'operations'], true) && ! has_permission('invoices.create')) {
            return $this->jsonError('Forbidden.', 403);
        }
        $inv = $this->db->table('invoices')->where('id', $id)->get()->getRowArray();
        if (! $inv) {
            return $this->jsonError('Invoice not found.', 404);
        }
        if ($inv['status'] === 'Cancelled') {
            return $this->jsonError("Invoice {$inv['invoice_number']} is already Cancelled.", 422);
        }
        if ((float) $inv['paid_amount'] > 0) {
            return $this->jsonError('Cannot cancel invoice with payments recorded (' . format_inr($inv['paid_amount']) . '). Process refund first.', 422);
        }
        if ((int) ($inv['created_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: Invoice cancellation must be authorized by a different user than the invoice creator.', 403);
        }
        $reason = trim((string) $this->request->getPost('cancellation_reason'));
        if (mb_strlen($reason) < 5) {
            return $this->jsonError('Mandatory cancellation reason (at least 5 characters) is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('invoices')->where('id', $id)->update([
            'status'              => 'Cancelled',
            'balance_amount'      => 0,
            'cancelled_by'        => $this->currentUserId(),
            'cancelled_at'        => $now,
            'cancellation_reason' => $reason,
            'updated_at'          => $now,
        ]);
        log_audit('CANCEL_INVOICE', 'invoices', 'invoice', $id, "Cancelled invoice {$inv['invoice_number']}: {$reason}");
        return $this->jsonSuccess([], "Invoice {$inv['invoice_number']} cancelled.");
    }

    public function approveExpenseAjax(int $id)
    {
        if (! has_permission('expenses.approve')) {
            return $this->jsonError('Only authorized approvers can approve/reject expenses.', 403);
        }
        $exp = $this->db->table('expenses')->where('id', $id)->get()->getRowArray();
        if (! $exp) {
            return $this->jsonError('Expense record not found.', 404);
        }
        if ((int) ($exp['created_by'] ?? 0) === $this->currentUserId()) {
            return $this->jsonError('Maker-Checker Violation: You cannot approve or reject an expense you submitted yourself.', 403);
        }
        $status = $this->request->getPost('approval_status') === 'Rejected' ? 'Rejected' : 'Approved';
        $notes  = trim((string) $this->request->getPost('approval_notes'));
        if ($status === 'Rejected' && $notes === '') {
            return $this->jsonError('Mandatory rejection notes are required when rejecting an expense.', 422);
        }
        $this->db->table('expenses')->where('id', $id)->update([
            'approval_status' => $status,
            'approval_notes'  => $notes ?: null,
            'approved_by'     => $this->currentUserId(),
            'approved_at'     => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);
        log_audit(strtoupper($status), 'expenses', 'expense', $id, "Marked expense {$exp['expense_code']} as {$status}" . ($notes ? ": {$notes}" : ''));
        return $this->jsonSuccess([], "Expense {$status}.");
    }

    public function deleteExpenseAjax(int $id)
    {
        if (! has_permission('expenses.delete')) {
            return $this->jsonError('Permission denied.', 403);
        }
        $this->db->table('expenses')->where('id', $id)->delete();
        log_audit('DELETE', 'expenses', 'expense', $id, "Deleted expense #{$id}");
        return $this->jsonSuccess([], 'Expense deleted.');
    }
}
