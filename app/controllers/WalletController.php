<?php
declare(strict_types=1);

final class WalletController extends Controller
{
    public function index(): void
    {
        $userId = (int)auth()['id'];
        $payment = new Payment();
        if (has_role('worker')) {
            $this->view('wallet/index', [
                'title' => 'My Wallet',
                'summary' => $payment->summary($userId),
                'payments' => $payment->wallet($userId),
                'withdrawals' => $payment->withdrawals($userId),
            ], 'dashboard');
            return;
        }
        $this->view('wallet/index', [
            'title' => 'My Wallet',
            'summary' => $payment->clientSummary($userId),
            'payments' => $payment->clientEscrow($userId),
            'deposits' => $payment->clientDeposits($userId),
        ], 'dashboard');
    }

    public function deposit(): void
    {
        $amount = (float)Request::input('amount');
        if ($amount <= 0) {
            Session::flash('error', 'Enter a valid deposit amount.');
            redirect('wallet');
        }
        $method = (string)Request::input('method', 'mobile_money');
        if (!in_array($method, ['mobile_money', 'bank', 'cash'], true)) {
            $method = 'mobile_money';
        }
        $reference = (string)Request::input('provider_reference');
        (new Payment())->deposit((int)auth()['id'], $amount, $method, $reference ?: null);
        (new Platform())->audit((int)auth()['id'], 'deposit', 'wallet_deposits');
        Session::flash('success', money($amount) . ' has been added to your wallet. You can now fund jobs into escrow.');
        redirect('wallet');
    }

    public function withdraw(): void
    {
        if (!has_role('worker')) {
            Session::flash('error', 'Only workers can withdraw earnings.');
            redirect('wallet');
        }
        $payment = new Payment();
        $summary = $payment->summary((int)auth()['id']);
        if ($summary['available'] <= 0) {
            Session::flash('error', 'You have no released earnings to withdraw yet.');
            redirect('wallet');
        }
        $account = (string)Request::input('account');
        if ($account === '') {
            Session::flash('error', 'Enter your mobile money number or bank account.');
            redirect('wallet');
        }
        $method = (string)Request::input('method', 'mobile_money');
        if (!in_array($method, ['mobile_money', 'bank', 'cash'], true)) {
            $method = 'mobile_money';
        }
        $reference = (string)Request::input('provider_reference');
        $amount = $summary['available'];
        $payment->workerWithdraw((int)auth()['id'], $amount, $method, $account, $reference ?: null);
        (new Platform())->audit((int)auth()['id'], 'withdraw', 'withdrawals');
        (new Notification())->create(
            (int)auth()['id'],
            'Withdrawal successful',
            money($amount) . ' has been paid out to your ' . str_replace('_', ' ', $method) . ' account (' . $account . ').',
            url('wallet')
        );
        Session::flash('success', money($amount) . ' withdrawn to your ' . str_replace('_', ' ', $method) . ' account.');
        redirect('wallet');
    }
}
