<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;}.box{border:1px solid #cbd5e1;padding:18px;}</style></head>
<body>
<div class="box">
    <h2 style="margin-top:0;color:#0f223d;"><?= esc($companyName) ?> — COMMISSION STATEMENT</h2>
    <p><strong>Commission Code:</strong> <?= esc($cm['commission_code']) ?></p>
    <p><strong>Channel Partner:</strong> <?= esc($cm['company_name']) ?> (<?= esc($cm['partner_code']) ?>) | PAN: <?= esc($cm['pan_number'] ?: '-') ?></p>
    <p><strong>Deal &amp; Property:</strong> <?= esc($cm['deal_code']) ?> | <?= esc($cm['property_code']) ?> — <?= esc($cm['property_title']) ?></p>
    <p><strong>Deal Value:</strong> INR <?= number_format((float)$cm['deal_amount'], 2) ?></p>
    <p><strong>Commission (<?= (float)$cm['commission_percent'] ?>%):</strong> INR <?= number_format((float)$cm['commission_amount'], 2) ?></p>
    <p><strong>TDS Deducted (<?= (float)$cm['tds_percent'] ?>%):</strong> INR <?= number_format((float)$cm['tds_amount'], 2) ?></p>
    <p><strong>Net Payable:</strong> INR <?= number_format((float)$cm['net_payable'], 2) ?></p>
    <p><strong>Approval Status:</strong> <?= esc($cm['approval_status']) ?> | <strong>Payout Status:</strong> <?= esc($cm['payout_status']) ?></p>
</div>
</body>
</html>
