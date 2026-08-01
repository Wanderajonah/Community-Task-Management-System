<?php
declare(strict_types=1);

final class AdminMiddleware
{
    public static function handle(): void
    {
        if (!auth()) {
            redirect('admin/login');
        }
        if (!has_role(['admin'])) {
            http_response_code(403);
            (new Controller())->view('errors/403', ['title' => 'Access denied']);
            exit;
        }
    }
}
