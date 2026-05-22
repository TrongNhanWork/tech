<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class GenericAdminModel extends Model
{
    public function count(string $table): int
    {
        return (int) $this->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    }

    public function latest(string $table, int $limit = 20): array
    {
        return $this->query("SELECT * FROM `$table` ORDER BY id DESC LIMIT " . (int) $limit)->fetchAll();
    }
}
