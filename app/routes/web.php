<?php
declare(strict_types=1);

$router = new Router();

$router->get('/', [PublicController::class, 'home']);
$router->post('/contact', [PublicController::class, 'contact']);
$router->post('/newsletter', [PublicController::class, 'newsletter']);
$router->get('/about', [PublicController::class, 'about']);
$router->get('/jobs', [PublicController::class, 'jobs']);

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/admin/login', [AuthController::class, 'adminLoginForm']);
$router->post('/admin/login', [AuthController::class, 'adminLogin']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/auth/google', [AuthController::class, 'googleRedirect']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);
$router->get('/auth/google/role', [AuthController::class, 'googleRole']);
$router->post('/auth/google/complete', [AuthController::class, 'googleComplete']);
$router->get('/forgot-password', [AuthController::class, 'forgotForm']);
$router->post('/forgot-password', [AuthController::class, 'forgot']);
$router->get('/reset-password', [AuthController::class, 'resetForm']);
$router->post('/reset-password', [AuthController::class, 'reset']);
$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);
$router->get('/profile', [ProfileController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/profile', [ProfileController::class, 'update'], [AuthMiddleware::class]);

$router->get('/tasks', [TaskController::class, 'index'], [AuthMiddleware::class]);
$router->get('/tasks/create-dialog', [TaskController::class, 'createDialog'], [AuthMiddleware::class]);
$router->post('/tasks', [TaskController::class, 'store'], [AuthMiddleware::class]);
$router->get('/tasks/show', [TaskController::class, 'show'], [AuthMiddleware::class]);
$router->get('/tasks/edit', [TaskController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/tasks/update', [TaskController::class, 'update'], [AuthMiddleware::class]);
$router->post('/tasks/apply', [TaskController::class, 'apply'], [AuthMiddleware::class]);
$router->post('/applications/action', [TaskController::class, 'applicationAction'], [AuthMiddleware::class]);
$router->post('/applications/respond', [TaskController::class, 'respond'], [AuthMiddleware::class]);
$router->post('/ratings', [TaskController::class, 'rate'], [AuthMiddleware::class]);
$router->post('/payments', [TaskController::class, 'fund'], [AuthMiddleware::class]);
$router->post('/tasks/complete', [TaskController::class, 'complete'], [AuthMiddleware::class]);
$router->get('/wallet', [WalletController::class, 'index'], [AuthMiddleware::class]);
$router->post('/wallet/deposit', [WalletController::class, 'deposit'], [AuthMiddleware::class]);
$router->post('/wallet/withdraw', [WalletController::class, 'withdraw'], [AuthMiddleware::class]);

$router->get('/chat', [ChatController::class, 'index'], [AuthMiddleware::class]);
$router->get('/chat/poll', [ChatController::class, 'poll'], [AuthMiddleware::class]);
$router->post('/chat/send', [ChatController::class, 'send'], [AuthMiddleware::class]);
$router->post('/chat/start', [ChatController::class, 'start'], [AuthMiddleware::class]);

$router->get('/community', [CommunityController::class, 'index'], [AuthMiddleware::class]);

$router->get('/admin', [AdminController::class, 'index'], [AdminMiddleware::class]);
$router->get('/admin/users', [AdminController::class, 'users'], [AdminMiddleware::class]);
$router->post('/admin/users/verify', [AdminController::class, 'verifyWorker'], [AdminMiddleware::class]);
$router->post('/admin/users/status', [AdminController::class, 'userStatus'], [AdminMiddleware::class]);
$router->get('/admin/users/create', [AdminController::class, 'createUserForm'], [AdminMiddleware::class]);
$router->post('/admin/users/store', [AdminController::class, 'storeUser'], [AdminMiddleware::class]);
$router->get('/admin/tasks', [AdminController::class, 'tasks'], [AdminMiddleware::class]);
$router->post('/admin/tasks/approval', [AdminController::class, 'taskApproval'], [AdminMiddleware::class]);
$router->get('/admin/manage', [AdminController::class, 'manage'], [AdminMiddleware::class]);
$router->post('/admin/manage/save', [AdminController::class, 'save'], [AdminMiddleware::class]);
$router->post('/admin/manage/delete', [AdminController::class, 'delete'], [AdminMiddleware::class]);
$router->get('/admin/reports', [AdminController::class, 'reports'], [AdminMiddleware::class]);
$router->get('/admin/payouts', [AdminController::class, 'payouts'], [AdminMiddleware::class]);
$router->post('/admin/payouts/mark', [AdminController::class, 'payout'], [AdminMiddleware::class]);

return $router;
