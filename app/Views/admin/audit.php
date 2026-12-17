<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>Timestamp</th><th>User</th><th>Role</th><th>Module</th><th>Action</th><th>Description</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $l): ?>
                <tr>
                    <td class="small text-nowrap"><?= esc($l['created_at']) ?></td>
                    <td class="small fw-semibold"><?= esc($l['user_name']) ?></td>
                    <td class="small"><?= esc($l['role_slug']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= esc($l['module']) ?></span></td>
                    <td><span class="badge bg-navy"><?= esc($l['action']) ?></span></td>
                    <td class="small"><?= esc($l['description']) ?></td>
                    <td class="small text-muted"><?= esc($l['ip_address']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
