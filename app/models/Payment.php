<?php
declare(strict_types=1);

final class Payment extends Model
{
    public function forTask(int $taskId): ?array
    {
        return $this->first('SELECT * FROM payments WHERE task_id=? ORDER BY id DESC LIMIT 1', [$taskId]);
    }

    public function find(int $id): ?array
    {
        return $this->first('SELECT * FROM payments WHERE id=?', [$id]);
    }

    public function payoutRow(int $id): ?array
    {
        return $this->first('SELECT p.*,t.title task_title,u.name client,w.name worker
            FROM payments p JOIN tasks t ON t.id=p.task_id JOIN users u ON u.id=p.payer_id JOIN users w ON w.id=p.payee_id
            WHERE p.id=?', [$id]);
    }

    public function feeFor(float $amount): float
    {
        return round($amount * (float)config('app.commission_rate', 0.05), 2);
    }

    public function fund(int $taskId, int $payerId, int $payeeId, float $amount, string $method, ?string $reference): void
    {
        $fee = $this->feeFor($amount);
        $existing = $this->forTask($taskId);
        if ($existing) {
            $this->query('UPDATE payments SET amount=?, platform_fee=?, method=?, provider_reference=?, status="pending", paid_at=NULL, updated_at=NOW() WHERE id=?', [
                $amount, $fee, $method, $reference, $existing['id'],
            ]);
            return;
        }
        $this->query('INSERT INTO payments (task_id,payer_id,payee_id,amount,platform_fee,method,provider_reference,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?,"pending",NOW(),NOW())', [
            $taskId, $payerId, $payeeId, $amount, $fee, $method, $reference,
        ]);
    }

    public function release(int $paymentId): void
    {
        $this->query('UPDATE payments SET status="completed", paid_at=NOW(), updated_at=NOW() WHERE id=? AND status="pending"', [$paymentId]);
    }

    public function payout(int $paymentId): void
    {
        $this->query('UPDATE payments SET paid_out_at=NOW(), updated_at=NOW() WHERE id=? AND status="completed"', [$paymentId]);
    }

    public function payoutQueue(): array
    {
        return $this->all('SELECT p.*,t.title task_title,u.name client,w.name worker
            FROM payments p JOIN tasks t ON t.id=p.task_id JOIN users u ON u.id=p.payer_id JOIN users w ON w.id=p.payee_id
            WHERE p.status="completed" AND p.paid_out_at IS NULL
            ORDER BY p.paid_at DESC');
    }

    public function recentPayouts(int $limit = 10): array
    {
        return $this->all('SELECT p.*,t.title task_title,u.name client,w.name worker
            FROM payments p JOIN tasks t ON t.id=p.task_id JOIN users u ON u.id=p.payer_id JOIN users w ON w.id=p.payee_id
            WHERE p.paid_out_at IS NOT NULL
            ORDER BY p.paid_out_at DESC LIMIT ' . max(1, (int)$limit));
    }

    public function wallet(int $userId): array
    {
        return $this->all('SELECT p.*,t.title task_title,t.status task_status,u.name client
            FROM payments p JOIN tasks t ON t.id=p.task_id JOIN users u ON u.id=p.payer_id
            WHERE p.payee_id=? AND p.status IN ("pending","completed")
            ORDER BY p.created_at DESC', [$userId]);
    }

    public function summary(int $userId): array
    {
        return [
            'escrow' => (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payee_id=? AND status="pending"', [$userId])['total'],
            'available' => (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payee_id=? AND status="completed" AND paid_out_at IS NULL', [$userId])['total'],
            'paid_out' => (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payee_id=? AND paid_out_at IS NOT NULL', [$userId])['total'],
            'total' => (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payee_id=? AND status="completed"', [$userId])['total'],
        ];
    }

    public function clientSummary(int $userId): array
    {
        $deposited = (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM wallet_deposits WHERE user_id=?', [$userId])['total'];
        $escrow = (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payer_id=? AND status="pending"', [$userId])['total'];
        $released = (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE payer_id=? AND status="completed"', [$userId])['total'];
        return [
            'deposited' => $deposited,
            'escrow' => $escrow,
            'released' => $released,
            'available' => $deposited - $escrow - $released,
        ];
    }

    public function deposit(int $userId, float $amount, string $method, ?string $reference): void
    {
        $this->query('INSERT INTO wallet_deposits (user_id,amount,method,provider_reference,created_at) VALUES (?,?,?,?,NOW())', [
            $userId, $amount, $method, $reference,
        ]);
    }

    public function workerWithdraw(int $workerId, float $amount, string $method, string $account, ?string $reference): void
    {
        $this->query('INSERT INTO withdrawals (worker_id,amount,method,account,provider_reference,created_at) VALUES (?,?,?,?,?,NOW())', [
            $workerId, $amount, $method, $account, $reference,
        ]);
        $this->query('UPDATE payments SET paid_out_at=NOW(), updated_at=NOW() WHERE payee_id=? AND status="completed" AND paid_out_at IS NULL', [$workerId]);
    }

    public function clientDeposits(int $userId): array
    {
        return $this->all('SELECT * FROM wallet_deposits WHERE user_id=? ORDER BY created_at DESC', [$userId]);
    }

    public function clientEscrow(int $userId): array
    {
        return $this->all('SELECT p.*,t.title task_title,w.name worker
            FROM payments p JOIN tasks t ON t.id=p.task_id JOIN users w ON w.id=p.payee_id
            WHERE p.payer_id=?
            ORDER BY p.created_at DESC', [$userId]);
    }

    public function withdrawals(int $workerId): array
    {
        return $this->all('SELECT * FROM withdrawals WHERE worker_id=? ORDER BY created_at DESC', [$workerId]);
    }
}
