<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">9-stage visual deal pipeline. Every stage change is logged with timestamp &amp; staff member.</div>
    <a href="<?= base_url('deals') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-table me-1"></i>Table View</a>
</div>

<div class="kanban-board mb-4">
    <?php foreach ($stages as $st): ?>
        <div class="kanban-col p-2">
            <div class="d-flex justify-content-between align-items-center px-2 py-1 mb-2 border-bottom">
                <span class="fw-bold small"><?= esc($st) ?></span>
                <span class="badge bg-navy"><?= count($grouped[$st] ?? []) ?></span>
            </div>
            <?php if (empty($grouped[$st])): ?>
                <div class="text-center text-muted small py-3">No deals</div>
            <?php else: foreach ($grouped[$st] as $d): ?>
                <div class="kanban-item">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold small text-primary"><?= esc($d['deal_code']) ?></span>
                        <span class="badge bg-light text-dark border"><?= esc($d['deal_type']) ?></span>
                    </div>
                    <div class="fw-semibold small"><?= esc($d['property_code']) ?> &middot; <?= esc($d['customer_name']) ?></div>
                    <div class="small text-muted mb-2"><?= format_inr_short($d['deal_amount']) ?> &middot; <?= esc($d['staff_name'] ?? 'Unassigned') ?></div>
                    <select class="form-select form-select-sm" onchange="moveDealStage(<?= (int)$d['id'] ?>, this.value)">
                        <?php foreach ($stages as $opt): ?>
                            <option value="<?= esc($opt) ?>" <?= $opt === $st ? 'selected' : '' ?>><?= esc($opt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Deal Stage-Change Audit History</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Deal</th><th>From Stage</th><th>To Stage</th><th>Changed By</th><th>Notes</th><th>Timestamp</th></tr></thead>
            <tbody>
            <?php foreach ($histories as $h): ?>
                <tr>
                    <td class="fw-semibold small"><?= esc($h['deal_code']) ?></td>
                    <td class="small text-muted"><?= esc($h['old_stage'] ?? '-') ?></td>
                    <td><?= status_badge($h['new_stage']) ?></td>
                    <td class="small"><?= esc($h['staff_name'] ?? 'System') ?></td>
                    <td class="small"><?= esc($h['notes']) ?></td>
                    <td class="small text-muted"><?= esc($h['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function moveDealStage(id, stage) {
    try {
        const fd = new FormData(); fd.append('stage', stage);
        const res = await BalajiERP.request('api/deals/' + id + '/move-stage', { method: 'POST', body: fd });
        BalajiERP.toast(res.message); setTimeout(() => location.reload(), 600);
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}
</script>
<?= $this->endSection() ?>
