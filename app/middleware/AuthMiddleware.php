<?php
declare(strict_types=1);

final class AuthMiddleware
{
    public static function handle(): void
    {
        if (!auth()) {
            Session::flash('error', 'Please login to continue.');
            redirect('login');
        }
    }
}
