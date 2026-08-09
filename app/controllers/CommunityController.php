<?php
declare(strict_types=1);

final class CommunityController extends Controller
{
    public function index(): void
    {
        $db = Database::connection();
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $this->view('community/index', [
            'title' => 'Community Notice Board',
            'announcements' => $db->query('SELECT * FROM announcements WHERE status IN ("published","new") ORDER BY published_at DESC, created_at DESC LIMIT 80')->fetchAll(),
            'events' => $db->query('SELECT * FROM events WHERE status="published" ORDER BY starts_at DESC LIMIT 50')->fetchAll(),
        ], $layout);
    }
}
