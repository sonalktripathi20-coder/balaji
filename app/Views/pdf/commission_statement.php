<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;}.box{border:1px solid #cbd5e1;padding:18px;}.muted{color:#64748b;font-size:11px;}.warn{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:8px 10px;margin:10px 0;}.meta{background:#f8fafc;border:1px solid #e2e8f0;padding:8px 10px;margin:10px 0;}</style></head>
<body>
<div class="box">
    <h2 style="margin-top:0;color:#0f223d;"><?= esc($companyName) ?> — DEAL-WISE COMMISSION STATEMENT</h2>
    <?php if (! empty($cm['is_reversed'])): ?>
    <div class="warn"><strong>REVERSED COMMISSION:</strong> <?= esc($cm['reversal_reason'] ?: 'Deal cancelled / unsuccessful') ?> (Reversed on <?= esc($cm['reversed_at'] ?: '-') ?>)</div>
    <?php endif; ?>
    <p><strong>Commission Code:</strong> <?= esc($cm['commission_code']) ?> &nbsp;|&nbsp; <strong>Rule Version:</strong> v<?= (int) ($cm['rule_version'] ?? 1) ?></p>
    <p><strong>Channel Partner:</strong> <?= esc($cm['company_name']) ?> (<?= esc($cm['partner_code']) ?>) | PAN: <?= esc($cm['pan_number'] ?: '-') ?></p>
    <p><strong>Deal &amp; Property:</strong> <?= esc($cm['deal_code']) ?> | <?= esc($cm['property_code']) ?> — <?= esc($cm['property_title']) ?></p>
    <div class="meta">
        <div><strong>Deal Value:</strong> INR <?= number_format((float) $cm['deal_amount'], 2) ?></div>
        <div><strong>Gross Commission (<?= (float) $cm['commission_percent'] ?>%):</strong> INR <?= number_format((float) $cm['commission_amount'], 2) ?></div>
        <div><strong>TDS Deducted (<?= (float) $cm['tds_percent'] ?>%):</strong> - INR <?= number_format((float) $cm['tds_amount'], 2) ?></div>
        <div><strong>Net Payable:</strong> INR <?= number_format((float) $cm['net_payable'], 2) ?></div>
        <?php if (! empty($cm['calculation_breakdown'])): ?>
        <div class="muted" style="margin-top:6px;">Breakdown: <?= esc($cm['calculation_breakdown']) ?></div>
        <?php endif; ?>
    </div>
    <p><strong>Approval Status:</strong> <?= esc($cm['approval_status']) ?> &nbsp;|&nbsp; <strong>Payout Status:</strong> <?= esc($cm['payout_status']) ?> &nbsp;|&nbsp; <strong>Payout Request:</strong> <?= esc($cm['payout_request_status'] ?? 'None') ?></p>
    <p><strong>Unique Transaction Reference (UTR):</strong> <?= esc($cm['payment_reference'] ?: 'Pending Release') ?> <?php if (! empty($cm['paid_at'])): ?>| <strong>Paid At:</strong> <?= esc($cm['paid_at']) ?><?php endif; ?></p>
    <?php if (($cm['dispute_status'] ?? 'None') !== 'None'): ?>
    <p><strong>Dispute Status:</strong> <?= esc($cm['dispute_status']) ?> — <?= esc($cm['dispute_reason'] ?: '-') ?> <?php if (! empty($cm['dispute_resolution'])): ?>(Resolution: <?= esc($cm['dispute_resolution']) ?>)<?php endif; ?></p>
    <?php endif; ?>
</div>
</body>
</html>