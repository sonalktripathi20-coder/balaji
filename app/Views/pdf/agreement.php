<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;line-height:1.5;}</style></head>
<body>
    <h2 style="color:#0f223d;border-bottom:2px solid #0f223d;padding-bottom:8px;"><?= esc($companyName) ?> — <?= esc($ag['agreement_type']) ?></h2>
    <p><strong>Agreement Code:</strong> <?= esc($ag['agreement_code']) ?> | <strong>Template:</strong> <?= esc($ag['template_name']) ?></p>
    <p><strong>Property:</strong> <?= esc($ag['property_code']) ?> — <?= esc($ag['property_title']) ?></p>
    <p><strong>Owner / Licensor:</strong> <?= esc($ag['owner_name'] ?? '-') ?></p>
    <p><strong>Tenant / Buyer:</strong> <?= esc($ag['tenant_name'] ?? '-') ?></p>
    <p><strong>Term:</strong> <?= esc($ag['start_date']) ?> to <?= esc($ag['end_date'] ?? 'Ongoing') ?></p>
    <p><strong>Monthly Rent:</strong> INR <?= number_format((float)$ag['monthly_rent'], 2) ?> | <strong>Security Deposit:</strong> INR <?= number_format((float)$ag['security_deposit'], 2) ?></p>
    <hr>
    <div><?= $ag['terms_html'] ?></div>
</body>
</html>
