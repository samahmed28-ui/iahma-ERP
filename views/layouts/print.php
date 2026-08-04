<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($title ?? 'Print') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 1.5rem; color: #222; }
        @media print { .no-print { display: none !important; } }
        h1 { font-size: 1.4rem; }
        table { font-size: .9rem; }
    </style>
</head>
<body>
<div class="no-print mb-3">
    <button class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
    <button class="btn btn-outline-secondary" onclick="history.back()">Back</button>
</div>
<?= $content ?>
</body>
</html>
