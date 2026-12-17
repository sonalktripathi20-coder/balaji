<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Move leads across configurable inquiry stages. Consent-gated stages enforce customer confirmation.</div>
    <a href="<?= base_url('leads') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-table me-1"></i>Table View</a>
</div>

<div class="kanban-board">
    <?php foreach ($stages as $st): ?>
        <div class="kanban-col p-2">
            <div class="d-flex justify-content-between align-items-center px-2 py-1 mb-2 border-bottom">
                <span class="fw-bold small"><?= esc($st['name']) ?></span>
                <span class="badge bg-navy"><?= count($grouped[$st['id']] ?? []) ?></span>
            </div>
            <?php if (empty($grouped[$st['id']])): ?>
                <div class="text-center text-muted small py-3">No leads</div>
            <?php else: foreach ($grouped[$st['id']] as $l): ?>
                <div class="kanban-item">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold small text-primary"><?= esc($l['lead_code']) ?></span>
                        <?= status_badge($l['priority']) ?>
                    </div>
                    <div class="fw-semibold small"><?= esc($l['customer_name']) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= esc($l['property_code'] ?: 'General Requirement') ?> &middot; Consent: <?= esc($l['consent_status']) ?></div>
                    <div class="mt-2">
                        <select class="form-select form-select-sm" onchange="moveLeadStage(<?= (int)$l['id'] ?>, this.value)">
                            <?php foreach ($stages as $opt): ?>
                                <option value="<?= (int)$opt['id'] ?>" <?= (int)$opt['id'] === (int)$l['stage_id'] ? 'selected' : '' ?>><?= esc($opt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function moveLeadStage(leadId, stageId) {
    try {
        const fd = new FormData();
        fd.append('stage_id', stageId);
        const res = await BalajiERP.request('api/leads/' + leadId + '/move-stage', { method: 'POST', body: fd });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 600);
    } catch (e) {
        BalajiERP.toast(e.message, 'danger');
        setTimeout(() => location.reload(), 1200);
    }
}
</script>
<?= $this->endSection() ?>
