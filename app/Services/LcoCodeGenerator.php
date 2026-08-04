<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use PDO;

final class LcoCodeGenerator
{
    public static function next(): string
    {
        $prefix = (string) Settings::get('lco_code_prefix', 'LCO');
        $yearFmt = (string) Settings::get('lco_code_year_format', 'Y');
        $year = date($yearFmt);
        $like = $prefix . '-' . $year . '-%';

        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT lco_code FROM lcos WHERE lco_code LIKE :like ORDER BY id DESC LIMIT 1');
        $stmt->execute(['like' => $like]);
        $last = $stmt->fetchColumn();

        $seq = 1;
        if ($last && preg_match('/(\d+)$/', (string) $last, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $seq);
    }
}
