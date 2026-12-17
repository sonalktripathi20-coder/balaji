<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - Balaji Realty ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card border-0 shadow-sm p-4 text-center" style="max-width:460px;">
        <div class="mb-3 text-danger fs-1"><i class="bi bi-shield-lock-fill"></i></div>
        <h4 class="fw-bold text-dark">Access Denied (403)</h4>
        <p class="text-muted mb-4"><?= esc($message ?? 'You do not have permission to access this resource.') ?></p>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-primary">Return to My Dashboard</a>
            <a href="<?= base_url('logout') ?>" class="btn btn-outline-secondary">Switch Account</a>
        </div>
    </div>
</body>
</html>
