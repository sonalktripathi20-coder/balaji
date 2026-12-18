<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | <?= esc($companyName ?? 'Balaji Realty') ?> ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f1f4f9; color: #1e293b; }
        .login-brand-panel { background: #0f223d; color: #fff; }
        .role-item { background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 0.65rem; padding: 0.55rem 0.75rem; }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">
            <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                <div class="row g-0">
                    <!-- Brand & 4-Dashboard Overview Panel -->
                    <div class="col-lg-5 login-brand-panel p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <div class="bg-white text-dark rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                    <i class="bi bi-buildings-fill fs-5" style="color:#0f223d;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold tracking-tight"><?= esc(strtoupper($companyName ?? 'BALAJI REALTY')) ?></h5>
                                    <small class="text-white-50">Smart Real Estate ERP &amp; CRM</small>
                                </div>
                            </div>

                            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 mb-3 px-3 py-2">
                                <i class="bi bi-shield-lock me-1"></i> Unified Enterprise Sign In
                            </span>
                            <h3 class="fw-bold mb-2">Welcome Back</h3>
                            <p class="text-white-50 small mb-4">Sign in once with your registered account. The system automatically routes you to your authorized dashboard.</p>

                            <div class="mb-4">
                                <div class="text-uppercase text-white-50 fw-semibold mb-2" style="font-size:0.7rem;letter-spacing:.08em;">Four Main Workspaces</div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="role-item small">
                                            <div class="fw-semibold text-white"><i class="bi bi-shield-check text-info me-1"></i>Super Admin</div>
                                            <div class="text-white-50" style="font-size:0.7rem;">Platform &amp; Controls</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="role-item small">
                                            <div class="fw-semibold text-white"><i class="bi bi-person-badge text-info me-1"></i>Staff</div>
                                            <div class="text-white-50" style="font-size:0.7rem;">Tasks, CRM &amp; Calls</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="role-item small">
                                            <div class="fw-semibold text-white"><i class="bi bi-diagram-3 text-info me-1"></i>Channel Partner</div>
                                            <div class="text-white-50" style="font-size:0.7rem;">Referrals &amp; Payouts</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="role-item small">
                                            <div class="fw-semibold text-white"><i class="bi bi-clipboard2-check text-info me-1"></i>Operations</div>
                                            <div class="text-white-50" style="font-size:0.7rem;">KYC, Billing &amp; Ops</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="<?= base_url('chat') ?>" class="btn btn-sm btn-outline-light"><i class="bi bi-robot me-1"></i>Balaji AI Property Assistant</a>
                        </div>

                        <div class="border-top border-white border-opacity-10 pt-3 mt-4 small text-white-50">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-check2-circle text-info"></i> Role-based access control &amp; audit trail
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle text-info"></i> Centralized inventory, CRM, deals &amp; billing
                            </div>
                        </div>
                    </div>

                    <!-- Unified Sign In Form -->
                    <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1">Sign in to your account</h4>
                            <p class="text-muted small mb-0">Enter your registered Balaji Realty email address and password.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle me-1"></i><?= esc(session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>
                        <div id="loginAlert" class="alert d-none py-2 small"></div>

                        <form id="loginForm" method="post" action="<?= base_url('login') ?>">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold" for="loginEmail">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" id="loginEmail" class="form-control" value="<?= esc(old('email')) ?>" placeholder="name@balajirealty.com" autocomplete="email" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold" for="loginPassword">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePwd" aria-label="Toggle password visibility"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <button type="submit" class="btn w-100 py-2 fw-semibold text-white" id="loginSubmitBtn" style="background:#0f223d;">
                                <span class="btn-label">Sign In</span>
                            </button>
                        </form>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                            <span><i class="bi bi-shield-lock text-primary me-1"></i>Authenticated via MySQL &amp; bcrypt verification</span>
                            <span>Need access? Contact Super Admin</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
    const inp = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    if (icon) {
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
});
document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('loginSubmitBtn');
    const alertBox = document.getElementById('loginAlert');
    btn.disabled = true;
    btn.querySelector('.btn-label').textContent = 'Signing in...';
    alertBox.className = 'alert d-none py-2 small';

    try {
        const res = await fetch(this.getAttribute('action'), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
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
            btn.querySelector('.btn-label').textContent = 'Sign In';
        }
    } catch (err) {
        this.submit();
    }
});
</script>
</body>
</html>
