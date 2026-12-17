<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { background: #0f223d; color: #fff; padding: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;"><?= esc($companyName) ?> — TAX INVOICE</h2>
        <div style="font-size:10px;"><?= esc($companyAddr) ?> | GSTIN: <?= esc($companyGst) ?></div>
    </div>
    <table style="border:none;">
        <tr>
            <td style="border:none;width:55%;">
                <strong>Billed To:</strong><br>
                <?= esc($inv['customer_name']) ?><br>
                <?= esc($inv['customer_address'] ?? '') ?><br>
                Mobile: <?= esc($inv['customer_mobile']) ?> | PAN: <?= esc($inv['pan_number'] ?: '-') ?>
            </td>
            <td style="border:none;width:45%;" class="right">
                <strong>Invoice No:</strong> <?= esc($inv['invoice_number']) ?><br>
                <strong>FY:</strong> <?= esc($inv['financial_year']) ?><br>
                <strong>Issue Date:</strong> <?= esc($inv['issue_date']) ?><br>
                <strong>Due Date:</strong> <?= esc($inv['due_date']) ?><br>
                <strong>Status:</strong> <?= esc($inv['status']) ?>
            </td>
        </tr>
    </table>
    <table>
        <thead><tr><th>Description</th><th>HSN/SAC</th><th class="right">Qty</th><th class="right">Rate</th><th class="right">Tax</th><th class="right">Line Total</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= esc($it['description']) ?></td>
                <td><?= esc($it['hsn_sac']) ?></td>
                <td class="right"><?= (float)$it['quantity'] ?></td>
                <td class="right">INR <?= number_format((float)$it['unit_price'], 2) ?></td>
                <td class="right">INR <?= number_format((float)$it['tax_amount'], 2) ?></td>
                <td class="right">INR <?= number_format((float)$it['line_total'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <table style="width:45%;margin-left:auto;">
        <tr><td>Subtotal</td><td class="right">INR <?= number_format((float)$inv['subtotal'], 2) ?></td></tr>
        <tr><td>Discount</td><td class="right">INR <?= number_format((float)$inv['discount_amount'], 2) ?></td></tr>
        <tr><td>Tax (<?= (float)$inv['tax_percent'] ?>%)</td><td class="right">INR <?= number_format((float)$inv['tax_amount'], 2) ?></td></tr>
        <tr><td>Late Fee</td><td class="right">INR <?= number_format((float)$inv['late_fee_amount'], 2) ?></td></tr>
        <tr><th>Total Amount</th><th class="right">INR <?= number_format((float)$inv['total_amount'], 2) ?></th></tr>
        <tr><td>Paid Amount</td><td class="right">INR <?= number_format((float)$inv['paid_amount'], 2) ?></td></tr>
        <tr><th>Balance Due</th><th class="right">INR <?= number_format((float)$inv['balance_amount'], 2) ?></th></tr>
    </table>
</body>
</html>
