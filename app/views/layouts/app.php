<!doctype html>
<html lang="en" data-bs-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? config('app.name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/task-dialog.css') ?>" rel="stylesheet">
</head>
<body class="app-layout">
<nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= url('dashboard') ?>"><img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="nav-brand-img"></a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url('tasks') ?>">Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('community') ?>">Community</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('chat') ?>">Chat</a></li>
                <?php if (has_role(['admin'])): ?><li class="nav-item"><a class="nav-link" href="<?= url('admin') ?>">Admin</a></li><?php endif; ?>
            </ul>
            <button class="btn btn-sm btn-outline-secondary me-2" data-theme-toggle title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
            <a class="btn btn-sm btn-outline-primary me-2" href="<?= url('profile') ?>"><?= e(auth()['name'] ?? '') ?></a>
            <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right"></i></button></form>
        </div>
    </div>
</nav>
<main class="container-fluid py-4">
    <?php if ($msg = Session::flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = Session::flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
    <?= $content ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/task-dialog.js') ?>"></script>
</body>
</html>
