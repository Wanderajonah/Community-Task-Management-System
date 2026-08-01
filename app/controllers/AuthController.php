<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Login'], 'auth');
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Register', 'communities' => (new Platform())->communities()], 'auth');
    }

    public function adminLoginForm(): void
    {
        if (has_role(['admin'])) {
            redirect('admin');
        }
        $this->view('auth/admin_login', ['title' => 'Admin Login'], 'auth');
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
        if ($user['status'] !== 'active') {
            Session::flash('error', 'Your account is not active.');
            redirect('login');
        }
        Session::regenerate();
        Session::put('user', ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);
        (new Platform())->audit((int)$user['id'], 'login', 'users', (int)$user['id']);
        if (in_array($user['role'], ['admin'], true)) {
            redirect('admin');
        }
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
            Mailer::send($email, 'Reset your Banda CTMS password', '<p>Use this secure reset link:</p><p><a href="' . e($link) . '">' . e($link) . '</a></p>');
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
}
