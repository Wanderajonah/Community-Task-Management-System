<?php
declare(strict_types=1);

final class PublicController extends Controller
{
    public function home(): void
    {
        $this->view('public/home', ['title' => 'Banda Community Task Marketplace', 'data' => (new Platform())->landing()], 'public');
    }

    public function about(): void
    {
        $this->view('public/about', ['title' => 'About Us · CTMS', 'data' => (new Platform())->landing()], 'public');
    }

    public function jobs(): void
    {
        $filters = ['status' => 'open'];
        if ((int)Request::input('category') > 0) {
            $filters['category_id'] = (int)Request::input('category');
        }
        $jobType = (string)Request::input('job_type');
        if (in_array($jobType, ['paid', 'volunteer'], true)) {
            $filters['job_type'] = $jobType;
        }
        if ($q = trim((string)Request::input('q'))) {
            $filters['q'] = $q;
        }
        $jobs = (new Task())->listing($filters);
        $this->view('public/jobs', [
            'title' => 'Browse Jobs · CTMS',
            'stats' => (new Platform())->stats(),
            'categories' => (new Platform())->categories(),
            'jobs' => $jobs,
            'total' => count($jobs),
            'filters' => $filters,
        ], 'public');
    }

    public function contact(): void
    {
        Csrf::verify();
        $data = Request::all();
        $errors = Validator::require($data, ['name' => 'Name', 'email' => 'Email', 'message' => 'Message']);
        if ($errors || !Validator::email($data['email'])) {
            Session::flash('error', 'Please provide a valid name, email and message.');
            redirect('/#contact');
        }
        (new AdminRepository())->save('announcements', [
            'title' => 'Contact request from ' . $data['name'],
            'body' => $data['message'] . "\nEmail: " . $data['email'],
            'type' => 'contact',
            'status' => 'new',
            'published_at' => date('Y-m-d H:i:s'),
        ]);
        Session::flash('success', 'Your message has been received.');
        redirect('/#contact');
    }

    public function newsletter(): void
    {
        Csrf::verify();
        $email = Request::input('email');
        if (!Validator::email((string)$email)) {
            Session::flash('error', 'Enter a valid email address.');
            redirect('/#newsletter');
        }
        Database::connection()->prepare('INSERT IGNORE INTO newsletter_subscribers (email,created_at) VALUES (?,NOW())')->execute([$email]);
        Session::flash('success', 'You have joined the community updates list.');
        redirect('/#newsletter');
    }
}
