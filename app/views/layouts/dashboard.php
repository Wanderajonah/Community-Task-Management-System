<?php
$__user = auth();
$__userName = $__user['name'] ?? 'Member';
$__userRole = str_replace('_', ' ', $__user['role'] ?? '');
$__initials = initials($__userName);
$__current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$unread = $unread ?? ((int)($__user['id'] ?? 0) ? (new Notification())->unreadCount((int)$__user['id']) : 0);
function dash_active(string $prefix, string $current): string
{
    return $current === $prefix || str_starts_with($current, rtrim($prefix, '/') . '/') ? ' active' : '';
}
?>
<!doctype html>
<html lang="en" data-bs-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Dashboard') ?> · Community Task Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/dashboard.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/task-dialog.css') ?>" rel="stylesheet">
</head>
<body class="dash-shell">
<div class="dash-wrapper">

    <aside class="dash-sidebar" id="dashSidebar">
        <div class="dash-brand">
            <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="dash-brand-img">
            <button type="button" class="dash-close" data-sidebar-close aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
        </div>

        <nav class="dash-nav">
            <div class="dash-menu-label">Menu</div>
            <a class="dash-link<?= $__current === '/dashboard' ? ' active' : '' ?>" href="<?= url('dashboard') ?>"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
            <a class="dash-link<?= dash_active('/tasks', $__current) ?>" href="<?= url('tasks') ?>"><i class="bi bi-list-task"></i><span><?= $__user['role'] === 'worker' ? 'Find Jobs' : 'My Tasks' ?></span></a>
            <a class="dash-link<?= dash_active('/chat', $__current) ?>" href="<?= url('chat') ?>"><i class="bi bi-chat-dots"></i><span>Messages</span></a>
            <a class="dash-link<?= dash_active('/community', $__current) ?>" href="<?= url('community') ?>"><i class="bi bi-people"></i><span>Community</span></a>

            <div class="dash-menu-label">Account</div>
            <a class="dash-link<?= dash_active('/profile', $__current) ?>" href="<?= url('profile') ?>"><i class="bi bi-person"></i><span>My Profile</span></a>
            <?php if ($__user['role'] === 'worker'): ?>
                <a class="dash-link<?= dash_active('/wallet', $__current) ?>" href="<?= url('wallet') ?>"><i class="bi bi-wallet2"></i><span>My Wallet</span></a>
                <a class="dash-link" href="<?= url('profile') ?>#worker"><i class="bi bi-patch-check"></i><span>Availability</span></a>
            <?php endif; ?>
        </nav>

        <div class="dash-sidebar-foot">
            <span class="dash-today"><i class="bi bi-calendar-event"></i> <?= e(date('F j, Y')) ?></span>
        </div>
    </aside>

    <div class="dash-backdrop" data-sidebar-backdrop></div>

    <div class="dash-main">
        <header class="dash-topbar">
            <button type="button" class="dash-toggle" data-sidebar-toggle aria-label="Open menu"><i class="bi bi-list"></i></button>

            <div class="dash-search" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Search tasks…" aria-label="Search">
            </div>

            <div class="dash-top-right">
                <button class="dash-icon-btn" data-theme-toggle title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
                <a class="dash-icon-btn position-relative" href="<?= url('chat') ?>" title="Messages"><i class="bi bi-chat-dots"></i></a>
                <a class="dash-icon-btn position-relative" href="<?= url('community') ?>" title="Community">
                    <i class="bi bi-bell"></i>
                    <?php if (!empty($unread)): ?><span class="dash-badge"><?= (int)$unread ?></span><?php endif; ?>
                </a>

                <div class="dropdown">
                    <a href="#" class="dash-profile-chip" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="dash-avatar"><?= e($__initials) ?></span>
                        <span class="dash-chip-meta">
                            <strong><?= e($__userName) ?></strong>
                            <small><?= e(ucfirst($__userRole)) ?></small>
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Signed in as</h6></li>
                        <li><span class="dropdown-item-text text-truncate"><?= e($__user['email'] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= url('profile') ?>"><i class="bi bi-person"></i>My profile</a></li>
                        <li><a class="dropdown-item" href="<?= url('') ?>"><i class="bi bi-house"></i>Visit site</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i>Logout</button></form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="dash-content">
            <?php if ($msg = Session::flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($msg = Session::flash('info')): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($msg = Session::flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/task-dialog.js') ?>"></script>
<script src="<?= asset('js/post-task.js') ?>"></script>
<script src="<?= asset('js/dashboard.js') ?>"></script>
</body>
</html>
