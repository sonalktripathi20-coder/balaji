<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h3 { margin: 0 0 8px; color: #0f223d; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px; text-align: left; }
        th { background: #0f223d; color: #fff; }
    </style>
</head>
<body>
    <h3><?= esc($companyName) ?> — <?= esc($title) ?></h3>
    <div style="font-size:9px;color:#64748b;">Generated on <?= date('d M Y H:i') ?></div>
    <table>
        <thead><tr><?php foreach ($headers as $h): ?><th><?= esc($h) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr><?php foreach ($r as $c): ?><td><?= esc((string) $c) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
