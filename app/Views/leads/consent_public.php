<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiry Consent Confirmation | <?= esc($companyName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
<div class="container" style="max-width:540px;">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="p-4 text-white" style="background:#0f223d;">
            <h5 class="fw-bold mb-1"><?= esc($companyName) ?></h5>
            <small class="text-white-50">Customer Inquiry Subscription &amp; Consent Portal</small>
        </div>
        <div class="p-4 bg-white">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small"><i class="bi bi-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <p class="small text-muted mb-3">Hello <strong><?= esc($lead['customer_name']) ?></strong>, please confirm your interest in proceeding with inquiry <code><?= esc($lead['lead_code']) ?></code>.</p>
            <div class="bg-light border rounded p-3 small mb-3">
                <div><strong>Service:</strong> <?= esc($lead['service_name'] ?? 'Real Estate Advisory') ?></div>
                <div><strong>Property:</strong> <?= esc($lead['property_title'] ?? 'Custom Shortlist') ?></div>
                <div><strong>Current Status:</strong> <?= status_badge($lead['consent_status']) ?></div>
            </div>
            <form method="post" action="<?= base_url('consent/' . $lead['consent_token']) ?>" class="d-flex gap-2">
                <?= csrf_field() ?>
                <button type="submit" name="decision" value="Confirmed" class="btn btn-success flex-fill fw-semibold"><i class="bi bi-check2-circle me-1"></i>Confirm Interest</button>
                <button type="submit" name="decision" value="Declined" class="btn btn-outline-danger flex-fill"><i class="bi bi-x-circle me-1"></i>Decline</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
