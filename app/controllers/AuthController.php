<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Login', 'featured' => (new Task())->featured()], 'auth');
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Register', 'communities' => (new Platform())->communities(), 'featured' => (new Task())->featured()], 'auth');
    }

    public function adminLoginForm(): void
    {
        if (has_role(['admin'])) {
            redirect('admin');
        }
        $this->view('auth/admin_login', ['title' => 'Admin Login', 'hide_brand' => true], 'auth');
    }

    public function login(): void
    {
        if (!RateLimiter::hit('login', 8, 300)) {
            Session::flash('error', 'Too many login attempts. Try again after a few minutes.');
            redirect('login');
        }
        $userModel = new User();
        $user = $userModel->findByEmail((string)Request::input('email'));
        if (!$user || !password_verify((string)Request::input('password'), $user['password'])) {
            Session::flash('error', 'Invalid email or password.');
            redirect('login');
        }
        if (in_array($user['role'], ['admin'], true)) {
            Session::flash('error', 'Admin accounts must sign in from the admin login page.');
            redirect('login');
        }
        if ($user['status'] !== 'active') {
            Session::flash('error', 'Your account is not active.');
            redirect('login');
        }
        Session::regenerate();
        Session::put('user', ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        (new Platform())->audit((int)$user['id'], 'login', 'users', (int)$user['id']);
        redirect('dashboard');
    }

    public function adminLogin(): void
    {
        if (!RateLimiter::hit('admin-login', 8, 300)) {
            Session::flash('error', 'Too many login attempts. Try again after a few minutes.');
            redirect('admin/login');
        }
        $userModel = new User();
        $user = $userModel->findByEmail((string)Request::input('email'));
        if (!$user || !password_verify((string)Request::input('password'), $user['password'])) {
            Session::flash('error', 'Invalid admin credentials.');
            redirect('admin/login');
        }
        if (!in_array($user['role'], ['admin'], true)) {
            Session::flash('error', 'This account does not have admin access.');
            redirect('admin/login');
        }
        if ($user['status'] !== 'active') {
            Session::flash('error', 'Your account is not active.');
            redirect('admin/login');
        }
        Session::regenerate();
        Session::put('user', ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        (new Platform())->audit((int)$user['id'], 'admin_login', 'users', (int)$user['id']);
        redirect('admin');
    }

    public function register(): void
    {
        $data = Request::all();
        $errors = Validator::require($data, ['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'password' => 'Password', 'role' => 'Role']);
        $allowed = ['client', 'worker'];
        if ($errors || !Validator::email($data['email']) || !in_array($data['role'], $allowed, true)) {
            Session::flash('error', 'Please complete the registration form correctly.');
            redirect('register');
        }
        if ((new User())->findByEmail($data['email'])) {
            Session::flash('error', 'An account already exists for that email.');
            redirect('register');
        }
        $id = (new User())->create($data);
        Session::regenerate();
        Session::put('user', ['id' => $id, 'name' => $data['name'], 'email' => $data['email'], 'role' => $data['role']]);
        (new Platform())->audit($id, 'register', 'users', $id);
        redirect('dashboard');
    }

    public function forgotForm(): void
    {
        $this->view('auth/forgot', ['title' => 'Forgot Password'], 'auth');
    }

    public function forgot(): void
    {
        $email = (string)Request::input('email');
        $user = (new User())->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            Database::connection()->prepare('INSERT INTO password_resets (email,token,created_at) VALUES (?,?,NOW())')->execute([$email, password_hash($token, PASSWORD_DEFAULT)]);
            $link = url('reset-password?email=' . urlencode($email) . '&token=' . urlencode($token));
            Mailer::send($email, 'Reset your Community Task Management System password', '<p>Use this secure reset link:</p><p><a href="' . e($link) . '">' . e($link) . '</a></p>');
        }
        Session::flash('success', 'If that email exists, a reset link has been sent.');
        redirect('forgot-password');
    }

    public function resetForm(): void
    {
        $this->view('auth/reset', ['title' => 'Reset Password', 'email' => Request::input('email'), 'token' => Request::input('token')], 'auth');
    }

    public function reset(): void
    {
        $email = (string)Request::input('email');
        $token = (string)Request::input('token');
        $row = Database::connection()->prepare('SELECT * FROM password_resets WHERE email=? ORDER BY created_at DESC LIMIT 1');
        $row->execute([$email]);
        $reset = $row->fetch();
        if (!$reset || !password_verify($token, $reset['token'])) {
            Session::flash('error', 'Invalid reset link.');
            redirect('forgot-password');
        }
        Database::connection()->prepare('UPDATE users SET password=?, updated_at=NOW() WHERE email=?')->execute([password_hash((string)Request::input('password'), PASSWORD_DEFAULT), $email]);
        Database::connection()->prepare('DELETE FROM password_resets WHERE email=?')->execute([$email]);
        Session::flash('success', 'Password reset. Login with the new password.');
        redirect('login');
    }

    public function logout(): void
    {
        $user = auth();
        $id = $user['id'] ?? null;
        if ($id) {
            (new Platform())->audit($id, 'logout', 'users', $id);
        }
        $isAdmin = in_array($user['role'] ?? '', ['admin'], true);
        Session::destroy();
        redirect($isAdmin ? 'admin/login' : 'login');
    }

    public function googleRedirect(): void
    {
        if (auth()) {
            redirect('dashboard');
        }
        $google = config('app.google', []);
        $clientId = (string)($google['client_id'] ?? '');
        if (!$clientId) {
            Session::flash('error', 'Sign in with Google is not configured yet.');
            redirect('login');
        }
        $state = bin2hex(random_bytes(16));
        Session::put('_oauth_state', $state);
        $params = [
            'client_id' => $clientId,
            'redirect_uri' => url('auth/google/callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ];
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
        exit;
    }

    public function googleCallback(): void
    {
        if (auth()) {
            redirect('dashboard');
        }
        $state = Session::get('_oauth_state');
        if (!$state || !hash_equals($state, (string)Request::input('state'))) {
            Session::flash('error', 'Google sign-in session expired. Please try again.');
            redirect('login');
        }
        Session::forget('_oauth_state');
        if (Request::input('error')) {
            Session::flash('error', 'Google sign-in was cancelled or failed.');
            redirect('login');
        }
        if (!RateLimiter::hit('google-login', 12, 300)) {
            Session::flash('error', 'Too many sign-in attempts. Try again after a few minutes.');
            redirect('login');
        }
        $google = config('app.google', []);
        $clientId = (string)($google['client_id'] ?? '');
        $clientSecret = (string)($google['client_secret'] ?? '');
        if (!$clientId || !$clientSecret) {
            Session::flash('error', 'Sign in with Google is not configured yet.');
            redirect('login');
        }

        $token = $this->googleHttp('https://oauth2.googleapis.com/token', [
            'code' => (string)Request::input('code'),
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => url('auth/google/callback'),
            'grant_type' => 'authorization_code',
        ]);
        if (empty($token['access_token'])) {
            Session::flash('error', 'Could not complete Google sign-in.');
            redirect('login');
        }

        $info = $this->googleGet('https://www.googleapis.com/oauth2/v2/userinfo', (string)$token['access_token']);
        $email = (string)($info['email'] ?? '');
        if (empty($info['id']) || !Validator::email($email) || empty($info['verified_email'])) {
            Session::flash('error', 'Google could not verify your email address.');
            redirect('login');
        }

        $googleId = (string)$info['id'];
        $userModel = new User();
        $user = $userModel->findByGoogleId($googleId) ?? $userModel->findByEmail($email);
        if ($user) {
            if ($user['status'] !== 'active') {
                Session::flash('error', 'Your account is not active.');
                redirect('login');
            }
            if (!$user['google_id']) {
                $userModel->linkGoogle((int)$user['id'], $googleId, (string)($info['picture'] ?? ''));
            }
            $this->signIn((int)$user['id']);
            return;
        }

        Session::put('_google_pending', [
            'google_id' => $googleId,
            'name' => trim((string)($info['name'] ?? '')) ?: $email,
            'email' => $email,
            'picture' => (string)($info['picture'] ?? ''),
        ]);
        redirect('auth/google/role');
    }

    public function googleRole(): void
    {
        if (!Session::get('_google_pending')) {
            redirect('register');
        }
        $this->view('auth/google_role', [
            'title' => 'Finish Signing Up',
            'pending' => Session::get('_google_pending'),
            'communities' => (new Platform())->communities(),
        ], 'auth');
    }

    public function googleComplete(): void
    {
        $pending = Session::get('_google_pending');
        if (!$pending) {
            Session::flash('error', 'Your Google sign-in session expired. Please try again.');
            redirect('register');
        }
        $role = (string)Request::input('role');
        $phone = trim((string)Request::input('phone'));
        if (!in_array($role, ['client', 'worker'], true) || $phone === '') {
            Session::flash('error', 'Please choose an account type and enter a phone number.');
            redirect('auth/google/role');
        }
        $userModel = new User();
        if ($userModel->findByEmail($pending['email'])) {
            Session::forget('_google_pending');
            Session::flash('error', 'An account already exists for that email.');
            redirect('login');
        }
        $id = $userModel->create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'phone' => $phone,
            'password' => bin2hex(random_bytes(24)),
            'google_id' => $pending['google_id'],
            'avatar' => $pending['picture'],
            'role' => $role,
            'community_id' => (int)Request::input('community_id') ?: null,
        ]);
        Session::forget('_google_pending');
        $this->signIn($id, 'google_register');
    }

    private function signIn(int $id, string $auditAction = 'google_login'): never
    {
        $user = (new User())->find($id);
        if (!$user) {
            redirect('login');
        }
        Session::regenerate();
        Session::put('user', ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        (new Platform())->audit((int)$user['id'], $auditAction, 'users', (int)$user['id']);
        if (in_array($user['role'], ['admin'], true)) {
            redirect('admin');
        }
        redirect('dashboard');
    }

    private function googleHttp(string $url, array $form): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($form),
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            curl_close($ch);
            return [];
        }
        $data = json_decode($raw, true);
        curl_close($ch);
        return is_array($data) ? $data : [];
    }

    private function googleGet(string $url, string $accessToken): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            curl_close($ch);
            return [];
        }
        $data = json_decode($raw, true);
        curl_close($ch);
        return is_array($data) ? $data : [];
    }
}
