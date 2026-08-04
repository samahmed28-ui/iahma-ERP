<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error <?= e((string)($code ?? 500)) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="auth-body">
<div class="card auth-card shadow border-0">
    <div class="card-body p-4 text-center">
        <h1 class="display-5 text-primary"><?= e((string)($code ?? 500)) ?></h1>
        <p class="mb-3"><?= e($message ?? 'Something went wrong.') ?></p>
        <a href="<?= e(base_url('dashboard')) ?>" class="btn btn-primary">Back to dashboard</a>
    </div>
</div>
</body>
</html>
