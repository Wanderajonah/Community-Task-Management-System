<?php
declare(strict_types=1);

final class WalletController extends Controller
{
    public function index(): void
    {
        if (!has_role(['worker'])) {
            Session::flash('error', 'Only workers have an earnings wallet.');
            redirect('dashboard');
        }
        $userId = (int)auth()['id'];
        $payment = new Payment();
        $this->view('wallet/index', [
            'title' => 'My Wallet',
            'summary' => $payment->summary($userId),
            'payments' => $payment->wallet($userId),
        ], 'dashboard');
    }
}
