<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1e293b;}.box{border:1px solid #cbd5e1;padding:18px;}.hdr{border-bottom:2px solid #0f223d;padding-bottom:8px;margin-bottom:12px;}.meta{background:#f8fafc;border:1px solid #e2e8f0;padding:10px;margin:10px 0;}</style></head>
<body>
<div class="box">
    <div class="hdr">
        <h2 style="margin:0;color:#0f223d;"><?= esc($companyName) ?> — PROPERTY INSPECTION REPORT</h2>
        <div style="font-size:11px;color:#64748b;">Inspection #<?= (int) $insp['id'] ?> <?= ! empty($insp['is_reinspection']) ? '(Reinspection of #' . (int) $insp['parent_inspection_id'] . ')' : '' ?> &nbsp;|&nbsp; Status: <?= esc($insp['status']) ?></div>
    </div>
    <p><strong>Property:</strong> <?= esc($insp['property_code']) ?> — <?= esc($insp['property_title']) ?></p>
    <p><strong>Inspection Date:</strong> <?= esc($insp['inspection_date']) ?> &nbsp;|&nbsp; <strong>Condition Rating:</strong> <?= esc($insp['condition_rating']) ?></p>
    <p><strong>Assigned Executive:</strong> <?= esc($insp['assigned_name'] ?: ($insp['inspector_name'] ?: '-')) ?> &nbsp;|&nbsp; <strong>Logged By:</strong> <?= esc($insp['inspector_name'] ?: '-') ?></p>
    <div class="meta">
        <div><strong>Checklist Completed:</strong> <?= ! empty($checklist) ? esc(implode(', ', $checklist)) : 'Standard Checklist Pending' ?></div>
        <div style="margin-top:6px;"><strong>Observations / Summary:</strong><br><?= nl2br(esc($insp['summary'])) ?></div>
        <?php if (! empty($insp['issues_found'])): ?>
        <div style="margin-top:6px;color:#b91c1c;"><strong>Issues Found:</strong> <?= esc($insp['issues_found']) ?></div>
        <?php endif; ?>
        <?php if (! empty($insp['reinspection_reason'])): ?>
        <div style="margin-top:6px;"><strong>Reinspection Reason:</strong> <?= esc($insp['reinspection_reason']) ?></div>
        <?php endif; ?>
    </div>
    <p><strong>Attached Photographs / Files:</strong> <?= count($photos) ?> file(s) on record</p>
</div>
</body>
</html>