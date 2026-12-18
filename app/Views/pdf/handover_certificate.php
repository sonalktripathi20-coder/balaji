<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;}.box{border:1px solid #cbd5e1;padding:20px;}.hdr{border-bottom:2px solid #0f223d;padding-bottom:8px;margin-bottom:14px;}.grid{background:#f8fafc;border:1px solid #e2e8f0;padding:10px;margin:10px 0;}.badge{display:inline-block;padding:2px 6px;border-radius:3px;font-size:10px;background:#dcfce7;color:#166534;}</style></head>
<body>
<div class="box">
    <div class="hdr">
        <h2 style="margin:0;color:#0f223d;"><?= esc($companyName) ?> — PROPERTY HANDOVER CERTIFICATE</h2>
        <div style="font-size:11px;color:#64748b;">Certificate No: <strong><?= esc($pf['form_code']) ?></strong> &nbsp;|&nbsp; Status: <?= esc($pf['status']) ?></div>
    </div>
    <p><strong>Property:</strong> <?= esc($pf['property_code']) ?> — <?= esc($pf['property_title']) ?></p>
    <p><strong>Customer / Occupant:</strong> <?= esc($pf['customer_name'] ?: '-') ?> <?= ! empty($pf['customer_mobile']) ? '(' . esc($pf['customer_mobile']) . ')' : '' ?></p>
    <p><strong>Handover Date:</strong> <?= esc($pf['handover_date']) ?></p>
    <div class="grid">
        <div><strong>Clearance Gates:</strong>
            Payment Clearance: <span class="badge"><?= ! empty($pf['payment_clearance_verified']) ? 'Verified' : 'Pending' ?></span> &nbsp;
            Agreement / Deal: <span class="badge"><?= ! empty($pf['agreement_verified']) ? 'Verified' : 'Pending' ?></span> &nbsp;
            Inspection: <span class="badge"><?= ! empty($pf['inspection_clearance_verified']) ? 'Completed' : 'Pending' ?></span> &nbsp;
            Utility Docs: <span class="badge"><?= ! empty($pf['utility_docs_verified']) ? 'Verified' : 'Pending' ?></span>
        </div>
        <div style="margin-top:8px;"><strong>Keys &amp; Access:</strong> <?= (int) $pf['keys_handed_over'] ?> Key(s) &nbsp;|&nbsp; <?= (int) ($pf['access_cards_count'] ?? 2) ?> Access Card(s)</div>
        <div><strong>Utility Meter Readings:</strong> Electric: <?= esc($pf['meter_reading_electric'] ?: '-') ?> &nbsp;|&nbsp; Water: <?= esc($pf['meter_reading_water'] ?: '-') ?></div>
    </div>
    <p><strong>Customer Acknowledgement:</strong> <?= ! empty($pf['signed_by_customer']) ? 'Confirmed' : 'Pending' ?> <?= ! empty($pf['acknowledged_at']) ? 'on ' . esc($pf['acknowledged_at']) : '' ?></p>
    <?php if (! empty($pf['customer_acknowledgement_notes'])): ?><p><strong>Customer Notes:</strong> <?= esc($pf['customer_acknowledgement_notes']) ?></p><?php endif; ?>
    <?php if (! empty($pf['remarks'])): ?><p><strong>Handover Remarks:</strong> <?= esc($pf['remarks']) ?></p><?php endif; ?>
    <p style="margin-top:16px;font-size:11px;color:#475569;">
        <strong>Prepared By (Maker):</strong> <?= esc($pf['created_by_name'] ?: '-') ?> &nbsp;|&nbsp;
        <strong>Approved By (Checker):</strong> <?= esc($pf['approved_by_name'] ?: 'Pending Checker Sign-Off') ?>
    </p>
</div>
</body>
</html>