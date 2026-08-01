<?php
declare(strict_types=1);

final class AdminRepository extends Model
{
    private array $tables = [
        'categories' => ['name','icon','description','status'],
        'communities' => ['name','division','description','status'],
        'announcements' => ['title','body','type','status','published_at'],
        'events' => ['title','body','venue','starts_at','status'],
        'cms_pages' => ['slug','title','body','type','status','sort_order'],
        'testimonials' => ['name','role','quote','status'],
        'partners' => ['name','website','status'],
    ];

    public function rows(string $table): array
    {
        $this->guard($table);
        return $this->all("SELECT * FROM {$table} ORDER BY id DESC LIMIT 300");
    }

    public function save(string $table, array $data): int
    {
        $fields = $this->guard($table);
        $clean = array_intersect_key($data, array_flip($fields));
        if (!empty($data['id'])) {
            $sets = implode(',', array_map(fn($f) => "{$f}=?", array_keys($clean)));
            $this->query("UPDATE {$table} SET {$sets}, updated_at=NOW() WHERE id=?", [...array_values($clean), $data['id']]);
            return (int)$data['id'];
        }
        $cols = implode(',', array_keys($clean));
        $marks = implode(',', array_fill(0, count($clean), '?'));
        $this->query("INSERT INTO {$table} ({$cols},created_at) VALUES ({$marks},NOW())", array_values($clean));
        return (int)$this->db->lastInsertId();
    }

    public function delete(string $table, int $id): void
    {
        $this->guard($table);
        $this->query("DELETE FROM {$table} WHERE id=?", [$id]);
    }

    private function guard(string $table): array
    {
        if (!isset($this->tables[$table])) {
            throw new InvalidArgumentException('Unsupported management table.');
        }
        return $this->tables[$table];
    }
}
