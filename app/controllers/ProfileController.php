<?php
declare(strict_types=1);

final class ProfileController extends Controller
{
    public function edit(): void
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT u.*,p.bio,p.address,p.national_id,wp.experience_years,wp.availability_status,wp.hourly_rate,wp.portfolio_url,wp.verification_status FROM users u LEFT JOIN profiles p ON p.user_id=u.id LEFT JOIN worker_profiles wp ON wp.user_id=u.id WHERE u.id=?');
        $stmt->execute([auth()['id']]);
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $this->view('profile/edit', ['title' => 'Profile', 'profile' => $stmt->fetch(), 'communities' => (new Platform())->communities()], $layout);
    }

    public function update(): void
    {
        $data = Request::all();
        $data['role'] = auth()['role'];
        (new User())->updateProfile(auth()['id'], $data);
        Session::put('user', ['id' => auth()['id'], 'name' => $data['name'], 'email' => auth()['email'], 'role' => auth()['role']]);
        Session::flash('success', 'Profile updated.');
        redirect('profile');
    }
}
