<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;}.box{border:1px solid #cbd5e1;padding:18px;}</style></head>
<body>
<div class="box">
    <h2 style="margin-top:0;color:#0f223d;"><?= esc($companyName) ?> — PAYMENT RECEIPT</h2>
    <p><strong>Receipt Number:</strong> <?= esc($pm['receipt_number']) ?></p>
    <p><strong>Date:</strong> <?= esc($pm['payment_date']) ?></p>
    <p><strong>Received From:</strong> <?= esc($pm['customer_name']) ?></p>
    <p><strong>Against Invoice:</strong> <?= esc($pm['invoice_number']) ?></p>
    <p><strong>Payment Mode:</strong> <?= esc($pm['payment_mode'] ?? 'Transfer') ?> (Ref: <?= esc($pm['reference_number'] ?: '-') ?>)</p>
    <p><strong>Amount Received:</strong> INR <?= number_format((float)$pm['amount'], 2) ?></p>
    <p><strong>Remaining Balance:</strong> INR <?= number_format((float)$pm['balance_amount'], 2) ?></p>
</div>
</body>
</html>
