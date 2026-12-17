<header class="erp-header d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggleBtn">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <h6 class="mb-0 fw-bold text-dark"><?= esc($pageTitle ?? 'Dashboard') ?></h6>
            <?php if (! empty($pageSubtitle)): ?>
                <small class="text-muted d-none d-sm-inline" style="font-size:0.75rem;"><?= esc($pageSubtitle) ?></small>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3">
        <span class="badge bg-light text-dark border d-none d-md-inline-flex align-items-center gap-1 fw-medium">
            <i class="bi bi-calendar3 text-primary"></i> FY <?= esc($financialYear ?? '2026-27') ?>
        </span>

        <?php if (in_array(user_role(), ['super_admin', 'staff', 'operations'], true)): ?>
            <a href="<?= base_url('smart/matcher') ?>" class="btn btn-sm btn-outline-primary d-none d-md-inline-flex align-items-center gap-1">
                <i class="bi bi-stars"></i> Smart Match
            </a>
        <?php endif; ?>

        <!-- Notifications Dropdown -->
        <div class="dropdown">
            <button class="btn btn-sm btn-light border position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell"></i>
                <?php if (($unreadNotifications ?? 0) > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.62rem;">
                        <?= (int) $unreadNotifications ?>
                    </span>
                <?php endif; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="width:320px;">
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light">
                    <span class="fw-semibold small">Notifications</span>
                    <button class="btn btn-link btn-sm p-0 text-decoration-none small" onclick="markAllNotificationsRead()">Mark all read</button>
                </div>
                <div class="list-group list-group-flush" style="max-height:280px;overflow-y:auto;">
                    <?php if (empty($headerNotifications)): ?>
                        <div class="p-3 text-center text-muted small">No notifications yet.</div>
                    <?php else: ?>
                        <?php foreach ($headerNotifications as $n): ?>
                            <a href="<?= esc($n['action_url'] ? base_url(ltrim($n['action_url'], '/')) : '#') ?>" class="list-group-item list-group-item-action py-2 px-3 <?= !$n['is_read'] ? 'bg-primary bg-opacity-10' : '' ?>">
                                <div class="d-flex justify-content-between">
                                    <strong class="small text-dark"><?= esc($n['title']) ?></strong>
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.62rem;"><?= esc($n['delivery_status']) ?></span>
                                </div>
                                <div class="text-muted text-truncate" style="font-size:0.75rem;"><?= esc($n['message']) ?></div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-sm btn-light border d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle text-primary"></i>
                <span class="d-none d-sm-inline small fw-medium"><?= esc($authUser['full_name'] ?? '') ?></span>
                <span class="badge bg-navy d-none d-md-inline" style="font-size:0.66rem;"><?= esc($authUser['role_name'] ?? '') ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm small">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold"><?= esc($authUser['full_name'] ?? '') ?></div>
                    <div class="text-muted" style="font-size:0.75rem;"><?= esc($authUser['email'] ?? '') ?></div>
                </li>
                <li><a class="dropdown-item py-2" href="<?= base_url(ltrim($authUser['dashboard_route'] ?? 'admin/dashboard', '/')) ?>"><i class="bi bi-speedometer2 me-2"></i>My Dashboard</a></li>
                <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
            </ul>
        </div>
    </div>
</header>
<script>
async function markAllNotificationsRead() {
    try {
        await BalajiERP.request('api/notifications/mark-read', { method: 'POST' });
        location.reload();
    } catch (e) {}
}
</script>
