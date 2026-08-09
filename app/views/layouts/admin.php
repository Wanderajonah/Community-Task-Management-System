<?php
$__user = auth();
$__userName = $__user['name'] ?? 'Admin';
$__userRole = str_replace('_', ' ', $__user['role'] ?? '');
$__initials = initials($__userName);
$__current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
parse_str(parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY) ?? '', $__qs);
$__userRoleFilter = ($__qs['role'] ?? '') === 'worker' ? 'worker' : 'client';
function admin_active(string $prefix, string $current): string
{
    return $current === $prefix || str_starts_with($current, rtrim($prefix, '/') . '/') ? ' active' : '';
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? config('app.name')) ?> · Community Task Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/dashboard.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/task-dialog.css') ?>" rel="stylesheet">
</head>
<body class="admin-shell">
<div class="mx-wrapper">

    <aside class="mx-sidebar" id="adminSidebar">
        <div class="mx-sidebar-header">
            <img src="<?= asset('images/favicon.png') ?>" alt="" class="mx-brand-icon">
            <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="mx-brand-img">
            <button type="button" class="mx-toggle mx-sidebar-close" data-sidebar-close aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
        </div>

        <nav class="mx-sidebar-nav">
            <div class="mx-menu-label">Main menu</div>

            <a class="mx-nav-link<?= $__current === '/admin' ? ' active' : '' ?>" href="<?= url('admin') ?>" title="Dashboard">
                <i class="bi bi-grid-1x2-fill"></i><span class="mx-nav-label">Dashboard</span>
            </a>

            <div class="mx-has-children<?= admin_active('/admin/manage', $__current) ? ' open' : '' ?>">
                <a class="mx-nav-link mx-submenu-toggle" href="#" title="Content">
                    <i class="bi bi-grid"></i><span class="mx-nav-label">Content</span>
                    <i class="bi bi-chevron-down mx-caret"></i>
                </a>
                <div class="mx-submenu">
                    <a class="mx-nav-link<?= ($_GET['table'] ?? '') === 'categories' ? ' active' : '' ?>" href="<?= url('admin/manage?table=categories') ?>" title="Categories"><i class="bi bi-circle-fill"></i><span class="mx-nav-label">Categories</span></a>
                    <a class="mx-nav-link<?= ($_GET['table'] ?? '') === 'announcements' ? ' active' : '' ?>" href="<?= url('admin/manage?table=announcements') ?>" title="Announcements"><i class="bi bi-circle-fill"></i><span class="mx-nav-label">Announcements</span></a>
                    <a class="mx-nav-link<?= ($_GET['table'] ?? '') === 'events' ? ' active' : '' ?>" href="<?= url('admin/manage?table=events') ?>" title="Events"><i class="bi bi-circle-fill"></i><span class="mx-nav-label">Events</span></a>
                </div>
            </div>

            <a class="mx-nav-link<?= admin_active('/admin/reports', $__current) ?>" href="<?= url('admin/reports') ?>" title="Reports">
                <i class="bi bi-file-earmark-bar-graph"></i><span class="mx-nav-label">Reports</span>
            </a>

            <a class="mx-nav-link<?= $__current === '/admin/users' && $__userRoleFilter !== 'worker' ? ' active' : '' ?>" href="<?= url('admin/users?role=client') ?>" title="Clients">
                <i class="bi bi-people"></i><span class="mx-nav-label">Clients</span>
            </a>

            <a class="mx-nav-link<?= $__current === '/admin/users' && $__userRoleFilter === 'worker' ? ' active' : '' ?>" href="<?= url('admin/users?role=worker') ?>" title="Workers">
                <i class="bi bi-person-check"></i><span class="mx-nav-label">Workers</span>
            </a>

            <a class="mx-nav-link<?= admin_active('/admin/tasks', $__current) ?>" href="<?= url('admin/tasks') ?>" title="Tasks">
                <i class="bi bi-list-task"></i><span class="mx-nav-label">Tasks</span>
            </a>

            <a class="mx-nav-link<?= admin_active('/admin/payouts', $__current) ?>" href="<?= url('admin/payouts') ?>" title="Payouts">
                <i class="bi bi-cash-coin"></i><span class="mx-nav-label">Payouts</span>
            </a>

            <div class="mx-menu-label">Overview</div>
            <a class="mx-nav-link" href="<?= url('dashboard') ?>" title="My dashboard"><i class="bi bi-speedometer2"></i><span class="mx-nav-label">My dashboard</span></a>
            <a class="mx-nav-link" href="<?= url('profile') ?>" title="My profile"><i class="bi bi-person"></i><span class="mx-nav-label">My profile</span></a>
            <a class="mx-nav-link" href="<?= url('chat') ?>" title="Messages"><i class="bi bi-chat-dots"></i><span class="mx-nav-label">Messages</span></a>
            <a class="mx-nav-link" href="<?= url('community') ?>" title="Community"><i class="bi bi-people"></i><span class="mx-nav-label">Community</span></a>
        </nav>

        <div class="mx-sidebar-footer">
            <span class="mx-nav-today"><i class="bi bi-calendar-event"></i> <span class="mx-nav-today-text"><?= e(date('F j, Y')) ?></span></span>
        </div>
    </aside>

    <div class="mx-backdrop" data-sidebar-backdrop></div>

    <div class="mx-main">
        <header class="mx-topbar">
            <button type="button" class="mx-toggle" data-sidebar-toggle aria-label="Open menu"><i class="bi bi-list"></i></button>

            <form class="mx-search" action="<?= url('admin/tasks') ?>" method="get" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search tasks, workers…" aria-label="Search">
            </form>

            <div class="topnav-right">
                <a class="btn btn-icon" href="<?= url('chat') ?>" title="Messages"><i class="bi bi-chat-dots"></i></a>
                <a class="btn btn-icon position-relative" href="<?= url('community') ?>" title="Community"><i class="bi bi-bell"></i><span class="topbar-dot"></span></a>

                <div class="dropdown topnav-profile">
                    <a href="#" class="profile-chip" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-sm"><?= e($__initials) ?></span>
                        <span class="pc-meta">
                            <strong><?= e($__userName) ?></strong>
                            <small><?= e($__userRole) ?></small>
                        </span>
                        <i class="bi bi-chevron-down pc-caret"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Signed in as</h6></li>
                        <li><span class="dropdown-item-text text-truncate"><?= e($__user['email'] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= url('profile') ?>"><i class="bi bi-person"></i>My profile</a></li>
                        <li><a class="dropdown-item" href="<?= url('dashboard') ?>"><i class="bi bi-speedometer2"></i>My dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i>Logout</button></form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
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
<script src="<?= asset('js/admin.js') ?>"></script>
<script src="<?= asset('js/task-dialog.js') ?>"></script>
<script src="<?= asset('js/post-task.js') ?>"></script>
</body>
</html>
