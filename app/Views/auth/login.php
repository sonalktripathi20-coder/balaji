<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($portalInfo['title']) ?> | Balaji Realty ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f1f4f9; color: #1e293b; }
        .login-brand-panel { background: #0f223d; color: #fff; }
        .demo-chip { cursor: pointer; transition: all .15s ease; border: 1px solid #e2e8f0; background: #fff; }
        .demo-chip:hover { border-color: #0f223d; background: #f8fafc; transform: translateY(-1px); }
        .portal-pill { font-size: 0.78rem; padding: 0.3rem 0.7rem; border-radius: 999px; }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                <div class="row g-0">
                    <!-- Brand & Portal Selector Panel -->
                    <div class="col-lg-5 login-brand-panel p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <div class="bg-white text-dark rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                    <i class="bi bi-buildings-fill fs-5" style="color:#0f223d;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold tracking-tight">BALAJI REALTY</h5>
                                    <small class="text-white-50">Smart Real Estate ERP &amp; CRM</small>
                                </div>
                            </div>

                            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 mb-3 px-3 py-2">
                                <i class="bi bi-shield-check me-1"></i> <?= esc($portalInfo['title']) ?>
                            </span>
                            <h3 class="fw-bold mb-2"><?= esc($portalInfo['title']) ?></h3>
                            <p class="text-white-50 small mb-4"><?= esc($portalInfo['subtitle']) ?></p>

                            <div class="mb-4">
                                <div class="text-uppercase text-white-50 fw-semibold mb-2" style="font-size:0.7rem;letter-spacing:.08em;">4 Dashboards + Self-Service Portal</div>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="<?= base_url('login') ?>" class="portal-pill text-decoration-none <?= !$portalKey ? 'bg-white text-dark fw-semibold' : 'bg-white bg-opacity-10 text-white' ?>">All</a>
                                    <?php foreach ($portals as $key => $p): ?>
                                        <a href="<?= base_url('login/' . $key) ?>" class="portal-pill text-decoration-none <?= $portalKey === $key ? 'bg-white text-dark fw-semibold' : 'bg-white bg-opacity-10 text-white' ?>">
                                            <?= esc($key === 'portal' ? 'Owner/Tenant Portal' : ucfirst($key)) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <a href="<?= base_url('chat') ?>" class="btn btn-sm btn-outline-light mt-2"><i class="bi bi-robot me-1"></i>Ask Balaji AI Assistant (Public)</a>
                        </div>

                        <div class="border-top border-white border-opacity-10 pt-3 small text-white-50">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-check2-circle text-info"></i> Role-based access control &amp; audit trail
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-info"></i> Centralized inventory, CRM, deals &amp; billing
                            </div>
                        </div>
                    </div>

                    <!-- Sign In Form & Demo Accounts -->
                    <div class="col-lg-7 bg-white p-4 p-md-5">
                        <h4 class="fw-bold mb-1">Sign in to your workspace</h4>
                        <p class="text-muted small mb-4">Enter your registered Balaji Realty credentials below.</p>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle me-1"></i><?= esc(session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>
                        <div id="loginAlert" class="alert d-none py-2 small"></div>

                        <form id="loginForm" method="post" action="<?= base_url('login') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="portal_key" value="<?= esc($portalKey ?? '') ?>">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" id="loginEmail" class="form-control" value="<?= esc(old('email')) ?>" placeholder="name@balajirealty.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePwd"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <button type="submit" class="btn w-100 py-2 fw-semibold text-white" id="loginSubmitBtn" style="background:#0f223d;">
                                <span class="btn-label">Sign In to Dashboard</span>
                            </button>
                        </form>

                        <hr class="my-4">

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Client Demo Quick-Fill Accounts</span>
                                <span class="badge bg-light text-secondary border">Password: <code>Balaji@2026</code></span>
                            </div>
                            <div class="row g-2">
                                <?php
                                $demoAccounts = [
                                    ['Super Admin', 'admin@balajirealty.com', 'bi-shield-lock', 'primary'],
                                    ['Staff (Sales)', 'staff@balajirealty.com', 'bi-person-badge', 'info'],
                                    ['Staff (Telecaller)', 'telecaller@balajirealty.com', 'bi-headset', 'warning'],
                                    ['Operations', 'operations@balajirealty.com', 'bi-gear-wide-connected', 'success'],
                                    ['Channel Partner', 'partner@balajirealty.com', 'bi-diagram-3', 'secondary'],
                                    ['Owner (Portal)', 'owner@balajirealty.com', 'bi-house-check', 'dark'],
                                    ['Tenant (Portal)', 'tenant@balajirealty.com', 'bi-key', 'danger'],
                                ];
                                foreach ($demoAccounts as $acc): ?>
                                    <div class="col-6 col-sm-4">
                                        <div class="demo-chip rounded-2 p-2 small" onclick="fillDemo('<?= $acc[1] ?>')">
                                            <div class="fw-semibold text-dark" style="font-size:0.78rem;">
                                                <i class="bi <?= $acc[2] ?> text-<?= $acc[3] ?> me-1"></i><?= $acc[0] ?>
                                            </div>
                                            <div class="text-muted text-truncate" style="font-size:0.68rem;"><?= $acc[1] ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function fillDemo(email) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPassword').value = 'Balaji@2026';
}
document.getElementById('togglePwd').addEventListener('click', function () {
    const inp = document.getElementById('loginPassword');
    inp.type = inp.type === 'password' ? 'text' : 'password';
});
document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('loginSubmitBtn');
    const alertBox = document.getElementById('loginAlert');
    btn.disabled = true;
    btn.querySelector('.btn-label').textContent = 'Signing in...';
    alertBox.className = 'alert d-none py-2 small';

    try {
        const res = await fetch(this.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(this)
        });
        const data = await res.json();
        if (res.ok && data.status === 'success') {
            window.location.href = data.data.redirect;
        } else {
            alertBox.className = 'alert alert-danger py-2 small';
            alertBox.textContent = data.message || 'Sign in failed.';
            if (data.csrfHash) {
                const csrfInput = this.querySelector('input[name="' + data.csrfName + '"]');
                if (csrfInput) csrfInput.value = data.csrfHash;
            }
            btn.disabled = false;
            btn.querySelector('.btn-label').textContent = 'Sign In to Dashboard';
        }
    } catch (err) {
        this.submit();
    }
});
</script>
</body>
</html>
