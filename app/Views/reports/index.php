<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-3">
        <div class="erp-card p-2">
            <div class="px-2 py-2 border-bottom fw-bold small text-uppercase text-muted">24 Standard Reports</div>
            <div class="list-group list-group-flush" style="max-height:74vh;overflow-y:auto;">
                <?php foreach ($catalog as $key => $label): ?>
                    <a href="<?= base_url('reports/' . $key) ?>" class="list-group-item list-group-item-action py-2 small <?= $activeType === $key ? 'active bg-navy border-0' : '' ?>">
                        <?= esc($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0"><?= esc($activeTitle) ?></h6>
                <small class="text-muted">Live database report &middot; <?= count($dataset['rows']) ?> row(s)</small>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('reports/export/pdf/' . $activeType) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
                <a href="<?= base_url('reports/export/excel/' . $activeType) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel (.xlsx)</a>
            </div>
        </div>

        <div class="erp-card p-3">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><?php foreach ($dataset['headers'] as $h): ?><th><?= esc($h) ?></th><?php endforeach; ?></tr></thead>
                    <tbody>
                    <?php if (empty($dataset['rows'])): ?>
                        <tr><td colspan="<?= max(1, count($dataset['headers'])) ?>" class="text-center text-muted py-4">No records match this report.</td></tr>
                    <?php else: foreach ($dataset['rows'] as $row): ?>
                        <tr><?php foreach ($row as $cell): ?><td class="small"><?= esc((string) $cell) ?></td><?php endforeach; ?></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
