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

function url(string $path = ''): string
{
    return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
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
