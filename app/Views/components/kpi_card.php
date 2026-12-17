<div class="kpi-card h-100">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <div class="kpi-label mb-1"><?= esc($label) ?></div>
            <div class="kpi-value"><?= esc($value) ?></div>
            <?php if (! empty($sub)): ?>
                <div class="text-muted mt-1" style="font-size:0.72rem;"><?= esc($sub) ?></div>
            <?php endif; ?>
        </div>
        <div class="kpi-icon bg-<?= esc($color ?? 'primary') ?>-subtle text-<?= esc($color ?? 'primary') ?>">
            <i class="bi <?= esc($icon ?? 'bi-graph-up') ?>"></i>
        </div>
    </div>
</div>
