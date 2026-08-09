<?php
declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    static $items = [];
    [$file, $name] = array_pad(explode('.', $key, 2), 2, null);
    if (!isset($items[$file])) {
        $path = __DIR__ . '/../config/' . $file . '.php';
        $items[$file] = is_file($path) ? require $path : [];
    }
    return $name ? ($items[$file][$name] ?? $default) : $items[$file];
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configured = config('app.url');
    $host = $configured ? (parse_url($configured, PHP_URL_HOST) ?: '') : '';
    $explicit = $host && !in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    if ($explicit) {
        $base = rtrim($configured, '/');
        return $base;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['SERVER_PORT'] ?? '') === '443';
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim((string)dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
    $base = $scheme . '://' . $host . $dir;
    return $base;
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function asset(string $path): string
{
    $clean = ltrim($path, '/');
    $version = '';
    $file = BASE_PATH . '/public/assets/' . $clean;
    if (is_file($file)) {
        $version = '?v=' . (string)filemtime($file);
    }
    return url('assets/' . $clean) . $version;
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
}

function auth(): ?array
{
    return Session::get('user');
}

function has_role(string|array $roles): bool
{
    $user = auth();
    $roles = (array)$roles;
    return $user && in_array($user['role'], $roles, true);
}

function money(mixed $amount): string
{
    return 'UGX ' . number_format((float)$amount, 0);
}

function time_ago(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 3600) {
        return max(1, (int)floor($diff / 60)) . 'm ago';
    }
    if ($diff < 86400) {
        return (int)floor($diff / 3600) . 'h ago';
    }
    return (int)floor($diff / 86400) . 'd ago';
}

function pay_period_label(string $period): string
{
    $map = [
        'per_hour' => 'per hour',
        'per_day' => 'per day',
        'per_week' => 'per week',
        'per_month' => 'per month',
        'per_square_metre' => 'per square metre',
        'lump_sum' => 'one-off payment',
        'negotiable' => 'negotiable',
    ];
    return $map[$period] ?? str_replace('_', ' ', $period);
}

function job_type_label(string $type): string
{
    return $type === 'volunteer' ? 'Volunteer' : 'Paid job';
}

function job_pay_short(array $task): string
{
    $period = (string)($task['pay_period'] ?? '');
    if (($task['job_type'] ?? '') === 'volunteer' || $period === 'volunteer') {
        return 'Volunteer';
    }
    if ($period === 'negotiable') {
        return 'Negotiable';
    }
    $rate = isset($task['pay_rate']) ? (float)$task['pay_rate'] : 0.0;
    if ($rate <= 0) {
        return ucfirst(str_replace('_', ' ', $period ?: 'lump_sum'));
    }
    $suffix = [
        'per_hour' => '/hr',
        'per_day' => '/day',
        'per_week' => '/wk',
        'per_month' => '/mo',
        'per_square_metre' => '/m²',
        'lump_sum' => '',
    ];
    return money($rate) . ($suffix[$period] ?? '');
}

function job_pay_text(array|float|null $payRateOrTask, string $payPeriod = ''): string
{
    if (is_array($payRateOrTask)) {
        $task = $payRateOrTask;
        $payRate = isset($task['pay_rate']) ? (float)$task['pay_rate'] : null;
        $payPeriod = (string)($task['pay_period'] ?? '');
        $jobType = (string)($task['job_type'] ?? 'paid');
    } else {
        $payRate = $payRateOrTask;
        $jobType = 'paid';
    }
    if ($jobType === 'volunteer' || $payPeriod === 'volunteer') {
        return 'Volunteer';
    }
    if ($payPeriod === 'negotiable') {
        return 'Negotiable';
    }
    if ($payRate === null || $payRate <= 0) {
        return pay_period_label($payPeriod);
    }
    return money($payRate) . ' ' . pay_period_label($payPeriod);
}

function upload_url(string $path): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function initials(string $name): string
{
    $parts = array_values(array_filter(explode(' ', trim($name)), fn($p) => $p !== ''));
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_substr($part, 0, 1);
    }
    return strtoupper($initials !== '' ? $initials : 'A');
}

function task_status_pill(string $status): string
{
    $map = [
        'completed' => 'success', 'open' => 'info', 'in_progress' => 'primary',
        'assigned' => 'secondary', 'pending_approval' => 'warning',
        'cancelled' => 'danger', 'rejected' => 'danger', 'archived' => 'dark',
    ];
    return $map[$status] ?? 'secondary';
}

function task_progress(string $status): int
{
    $map = ['pending_approval' => 10, 'open' => 25, 'assigned' => 45, 'in_progress' => 70, 'completed' => 100];
    return $map[$status] ?? 20;
}

function task_priority(mixed $budget): array
{
    $amount = (float)$budget;
    if ($amount >= 200000) {
        return ['High', 'danger'];
    }
    if ($amount >= 100000) {
        return ['Medium', 'warning'];
    }
    return ['Low', 'success'];
}
