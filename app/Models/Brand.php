<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Brand extends Model
{
    public function active(): array
    {
        return $this->query('SELECT * FROM brands WHERE status = 1 ORDER BY name')->fetchAll();
    }
}
