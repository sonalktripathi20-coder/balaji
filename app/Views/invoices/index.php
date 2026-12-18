<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap gap-2">
        <select id="invStatusFilter" class="form-select form-select-sm" style="width:160px;">
            <option value="">All Status</option><option>Paid</option><option>Partially Paid</option><option>Pending</option><option>Overdue</option><option>Cancelled</option><option>Refunded</option>
        </select>
        <select id="invCatFilter" class="form-select form-select-sm" style="width:180px;">
            <option value="">All Categories</option><option>Rental Invoice</option><option>Property Sale Invoice</option><option>Maintenance Invoice</option><option>Service Invoice</option><option>Other Charges</option>
        </select>
    </div>
    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#invoiceModal"><i class="bi bi-plus-lg me-1"></i>Create Invoice</button>
</div>

<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">Invoices</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Invoice No.</th><th>Category</th><th>Customer / Property</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="invTbody"><tr><td colspan="8" class="text-center text-muted py-4">Loading invoices...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Payment &amp; Receipt Ledger</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Receipt</th><th>Invoice</th><th>Customer</th><th>Mode / Ref</th><th>Date</th><th>Amount</th><th>Status</th><th class="text-end">PDF</th></tr></thead>
            <tbody id="payTbody"></tbody>
        </table>
    </div>
</div>

<!-- Create Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="invoiceForm" action="<?= base_url('api/invoices/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Generate Tax Invoice</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Category</label><select name="category" class="form-select form-select-sm"><option>Rental Invoice</option><option>Property Sale Invoice</option><option>Maintenance Invoice</option><option>Service Invoice</option><option>Other Charges</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer *</label><select name="customer_id" class="form-select form-select-sm" required><option value="">-- Select --</option><?php foreach ($customers as $c): ?><option value="<?= (int)$c['id'] ?>"><?= esc($c['full_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Property</label><select name="property_id" class="form-select form-select-sm"><option value="">-- Optional --</option><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Issue Date</label><input type="date" name="issue_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Due Date</label><input type="date" name="due_date" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+10 days')) ?>"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Tax Rule</label><select name="tax_id" class="form-select form-select-sm"><?php foreach ($taxes as $t): ?><option value="<?= (int)$t['id'] ?>"><?= esc($t['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Discount (INR)</label><input type="number" step="0.01" name="discount_amount" class="form-control form-control-sm" value="0"></div>
                </div>
                <div class="border rounded p-2 bg-light mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1"><strong class="small">Line Items</strong><button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="addInvLine()">+ Add Line</button></div>
                    <div id="invLines">
                        <div class="row g-2 mb-1">
                            <div class="col-6"><input type="text" name="item_desc[]" class="form-control form-control-sm" placeholder="Description" required></div>
                            <div class="col-2"><input type="number" step="0.01" name="item_qty[]" class="form-control form-control-sm" value="1" required></div>
                            <div class="col-4"><input type="number" step="0.01" name="item_rate[]" class="form-control form-control-sm" placeholder="Unit Price (INR)" required></div>
                        </div>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Late Fee (INR)</label><input type="number" step="0.01" name="late_fee_amount" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Notes</label><input type="text" name="notes" class="form-control form-control-sm"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Generate Invoice</button></div>
        </form>
    </div>
</div>

<!-- Record Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="paymentForm" action="<?= base_url('api/payments/record') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Record Payment / Refund</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="invoice_id" id="pm_inv_id">
                <div class="alert alert-light border py-2 small" id="pm_inv_info"></div>
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Amount (INR) *</label><input type="number" step="0.01" name="amount" id="pm_amount" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Payment Date</label><input type="date" name="payment_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Payment Mode</label><select name="payment_type_id" class="form-select form-select-sm"><?php foreach ($paymentTypes as $pt): ?><option value="<?= (int)$pt['id'] ?>"><?= esc($pt['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Reference / UTR / Cheque</label><input type="text" name="reference_number" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Bank Name</label><input type="text" name="bank_name" class="form-control form-control-sm"></div>
                    <div class="col-6 d-flex align-items-end gap-3 pb-1">
                        <label class="form-check-label small"><input type="checkbox" class="form-check-input" name="is_advance" value="1"> Advance</label>
                        <label class="form-check-label small text-danger"><input type="checkbox" class="form-check-input" name="is_refund" value="1"> Refund</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Receipt</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function addInvLine() {
    document.getElementById('invLines').insertAdjacentHTML('beforeend', `
        <div class="row g-2 mb-1">
            <div class="col-6"><input type="text" name="item_desc[]" class="form-control form-control-sm" placeholder="Description" required></div>
            <div class="col-2"><input type="number" step="0.01" name="item_qty[]" class="form-control form-control-sm" value="1" required></div>
            <div class="col-4"><input type="number" step="0.01" name="item_rate[]" class="form-control form-control-sm" placeholder="Unit Price" required></div>
        </div>`);
}
async function loadInvoices() {
    const p = new URLSearchParams({ status: document.getElementById('invStatusFilter').value, category: document.getElementById('invCatFilter').value });
    const res = await BalajiERP.request('api/invoices?' + p.toString());
    const rows = res.data || [];
    document.getElementById('invTbody').innerHTML = rows.length ? rows.map(i => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(i.invoice_number)}<div class="small text-muted">Due: ${BalajiERP.escapeHtml(i.due_date)}</div></td>
            <td class="small">${BalajiERP.escapeHtml(i.category)}</td>
            <td class="small">${BalajiERP.escapeHtml(i.customer_name)}<div class="text-muted">${BalajiERP.escapeHtml(i.property_code || '')}</div></td>
            <td>₹${Number(i.total_amount).toLocaleString('en-IN')}</td>
            <td class="text-success">₹${Number(i.paid_amount).toLocaleString('en-IN')}</td>
            <td class="fw-semibold text-danger">₹${Number(i.balance_amount).toLocaleString('en-IN')}</td>
            <td><span class="badge bg-${i.status==='Paid'?'success':(i.status==='Overdue'||i.status==='Cancelled'?'danger':'warning')}-subtle text-dark">${BalajiERP.escapeHtml(i.status)}</span></td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('invoices/pdf/' + i.id)}" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> PDF</a>
                ${Number(i.balance_amount) > 0 && i.status !== 'Cancelled' ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="openPayModal(${i.id}, '${BalajiERP.escapeHtml(i.invoice_number)}', ${i.balance_amount})">Pay</button>` : ''}
                ${Number(i.paid_amount) === 0 && i.status !== 'Cancelled' ? `<button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="cancelInv(${i.id}, '${BalajiERP.escapeHtml(i.invoice_number)}')">Cancel</button>` : ''}
            </td>
        </tr>`).join('') : '<tr><td colspan="8" class="text-center text-muted py-4">No invoices found.</td></tr>';
}
async function loadPayments() {
    const res = await BalajiERP.request('api/payments');
    const rows = res.data || [];
    document.getElementById('payTbody').innerHTML = rows.map(pm => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(pm.receipt_number)} ${Number(pm.is_refund)?'<span class="badge bg-danger">Refund</span>':''}</td>
            <td class="small">${BalajiERP.escapeHtml(pm.invoice_number)}</td>
            <td class="small">${BalajiERP.escapeHtml(pm.customer_name)}</td>
            <td class="small">${BalajiERP.escapeHtml(pm.payment_mode || '-')} (${BalajiERP.escapeHtml(pm.reference_number || '-')})</td>
            <td class="small">${BalajiERP.escapeHtml(pm.payment_date)}</td>
            <td class="fw-semibold">₹${Number(pm.amount).toLocaleString('en-IN')}</td>
            <td><span class="badge bg-${pm.reconciliation_status==='Reconciled'?'success':'warning'}-subtle text-dark">${BalajiERP.escapeHtml(pm.reconciliation_status)}</span></td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('payments/receipt/' + pm.id)}" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i></a>
                ${pm.reconciliation_status !== 'Reconciled' ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="reconcilePay(${pm.id})">Reconcile</button>` : ''}
            </td>
        </tr>`).join('');
}
async function cancelInv(id, invNo) {
    const reason = prompt(`Enter mandatory cancellation reason for ${invNo}:`);
    if (!reason || reason.trim().length < 5) { if (reason !== null) BalajiERP.toast('Cancellation reason must be at least 5 characters.', 'danger'); return; }
    try {
        const fd = new FormData(); fd.append('cancellation_reason', reason.trim());
        const res = await BalajiERP.request(`api/invoices/${id}/cancel`, { method: 'POST', body: fd });
        BalajiERP.toast(res.message); loadInvoices();
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}
async function reconcilePay(id) {
    try {
        const res = await BalajiERP.request(`api/payments/${id}/reconcile`, { method: 'POST', body: new FormData() });
        BalajiERP.toast(res.message); loadPayments();
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}
function openPayModal(id, invNo, bal) {
    document.getElementById('pm_inv_id').value = id;
    document.getElementById('pm_amount').value = bal;
    document.getElementById('pm_inv_info').textContent = `Invoice: ${invNo} | Outstanding Balance: ₹${Number(bal).toLocaleString('en-IN')}`;
    bootstrap.Modal.getOrCreateInstance('#paymentModal').show();
}
document.addEventListener('DOMContentLoaded', () => {
    loadInvoices(); loadPayments();
    document.getElementById('invStatusFilter').addEventListener('change', loadInvoices);
    document.getElementById('invCatFilter').addEventListener('change', loadInvoices);
    BalajiERP.bindAjaxForm('#invoiceForm', () => { bootstrap.Modal.getOrCreateInstance('#invoiceModal').hide(); loadInvoices(); });
    BalajiERP.bindAjaxForm('#paymentForm', () => { bootstrap.Modal.getOrCreateInstance('#paymentModal').hide(); loadInvoices(); loadPayments(); });
});
</script>
<?= $this->endSection() ?>
