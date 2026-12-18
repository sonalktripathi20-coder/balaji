<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Expenses above <?= format_inr(get_setting('expense_approval_threshold', 10000)) ?> require Super Admin approval.</div>
    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#expenseModal"><i class="bi bi-plus-lg me-1"></i>Add Expense</button>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Title &amp; Vendor</th><th>Category</th><th>Property</th><th>Date</th><th>Amount</th><th>Approval</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="expTbody"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="expenseForm" action="<?= base_url('api/expenses/save') ?>" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Log Business / Property Expense</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Category</label><select name="expense_category_id" class="form-select form-select-sm"><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Property (Optional)</label><select name="property_id" class="form-select form-select-sm"><option value="">Business Overhead</option><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Amount (INR) *</label><input type="number" step="0.01" name="amount" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Expense Date</label><input type="date" name="expense_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Vendor Name</label><input type="text" name="vendor_name" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Payment Status</label><select name="payment_status" class="form-select form-select-sm"><option>Paid</option><option>Pending</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Upload Bill (PDF/Image)</label><input type="file" name="bill_file" class="form-control form-control-sm"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Expense</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const canApprove = <?= has_permission('expenses.approve') ? 'true' : 'false' ?>;
async function loadExpenses() {
    const res = await BalajiERP.request('api/expenses');
    const rows = res.data || [];
    document.getElementById('expTbody').innerHTML = rows.map(e => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(e.expense_code)}</td>
            <td><div class="fw-semibold small">${BalajiERP.escapeHtml(e.title)}</div><small class="text-muted">${BalajiERP.escapeHtml(e.vendor_name || '-')}</small></td>
            <td class="small">${BalajiERP.escapeHtml(e.category_name || '-')}</td>
            <td class="small">${BalajiERP.escapeHtml(e.property_code || 'Overhead')}</td>
            <td class="small">${BalajiERP.escapeHtml(e.expense_date)}</td>
            <td class="fw-semibold">₹${Number(e.amount).toLocaleString('en-IN')}</td>
            <td><span class="badge bg-${e.approval_status==='Approved'?'success':(e.approval_status==='Rejected'?'danger':'warning')}-subtle text-dark">${BalajiERP.escapeHtml(e.approval_status)}</span>${e.approval_notes ? `<div class="small text-muted">${BalajiERP.escapeHtml(e.approval_notes)}</div>` : ''}</td>
            <td class="text-end text-nowrap">
                ${canApprove && e.approval_status==='Pending' ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="decideExp(${e.id},'Approved')">Approve</button>
                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="decideExp(${e.id},'Rejected')">Reject</button>` : ''}
            </td>
        </tr>`).join('');
}
async function decideExp(id, st) {
    let notes = '';
    if (st === 'Rejected') {
        notes = prompt('Enter mandatory rejection notes:') || '';
        if (!notes.trim()) { BalajiERP.toast('Rejection notes are required.', 'danger'); return; }
    }
    try {
        const fd = new FormData(); fd.append('approval_status', st); fd.append('approval_notes', notes.trim());
        const res = await BalajiERP.request('api/expenses/' + id + '/approve', { method: 'POST', body: fd });
        BalajiERP.toast(res.message); loadExpenses();
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}
document.addEventListener('DOMContentLoaded', () => {
    loadExpenses();
    BalajiERP.bindAjaxForm('#expenseForm', () => { bootstrap.Modal.getOrCreateInstance('#expenseModal').hide(); loadExpenses(); });
});
</script>
<?= $this->endSection() ?>
