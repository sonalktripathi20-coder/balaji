<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($prop['property_code']) ?> | <?= esc($companyName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container" style="max-width:680px;">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="p-4 text-white" style="background:#0f223d;">
            <div class="d-flex justify-content-between align-items-center">
                <span class="badge bg-white text-dark"><?= esc($prop['property_code']) ?></span>
                <span class="badge bg-info text-dark"><?= esc($prop['status']) ?></span>
            </div>
            <h4 class="fw-bold mt-2 mb-1"><?= esc($prop['title']) ?></h4>
            <div class="small text-white-50"><i class="bi bi-geo-alt me-1"></i><?= esc(($prop['location_name'] ?? '') . ', ' . ($prop['zone_name'] ?? '')) ?></div>
        </div>
        <div class="p-4 bg-white">
            <div class="row g-3 small mb-3">
                <div class="col-6"><span class="text-muted d-block">Property Type</span><strong><?= esc($prop['property_type_name'] ?? '-') ?></strong></div>
                <div class="col-6"><span class="text-muted d-block">Building</span><strong><?= esc($prop['building_name'] ?? '-') ?></strong></div>
                <div class="col-6"><span class="text-muted d-block">Carpet / Built-up</span><strong><?= (float)$prop['carpet_area'] ?> / <?= (float)$prop['builtup_area'] ?> SqFt</strong></div>
                <div class="col-6"><span class="text-muted d-block">Furnishing</span><strong><?= esc($prop['furnishing_status']) ?></strong></div>
                <div class="col-6"><span class="text-muted d-block">Expected Sale</span><strong><?= format_inr($prop['expected_sale_price']) ?></strong></div>
                <div class="col-6"><span class="text-muted d-block">Expected Rent</span><strong><?= format_inr($prop['expected_rent']) ?>/mo</strong></div>
            </div>
            <p class="small text-muted"><?= esc($prop['description']) ?></p>
            <div class="alert alert-light border small mb-0 d-flex justify-content-between align-items-center">
                <span><strong><?= esc($companyName) ?></strong> Advisory Desk</span>
                <span><i class="bi bi-telephone me-1"></i><?= esc($companyPhone) ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>
