<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class MasterModel extends BaseModel
{
    public function states(bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM states';
        if ($activeOnly) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY name';
        return $this->db->query($sql)->fetchAll();
    }

    public function districtsByState(int $stateId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM districts WHERE state_id = :sid AND is_active = 1 ORDER BY name');
        $stmt->execute(['sid' => $stateId]);
        return $stmt->fetchAll();
    }

    public function citiesByDistrict(int $districtId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM cities WHERE district_id = :did AND is_active = 1 ORDER BY name');
        $stmt->execute(['did' => $districtId]);
        return $stmt->fetchAll();
    }

    public function statuses(): array
    {
        return $this->db->query('SELECT * FROM lco_statuses WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function businessTypes(): array
    {
        return $this->db->query('SELECT * FROM business_types WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function areaTypes(): array
    {
        return $this->db->query('SELECT * FROM area_types WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function services(bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM services';
        if ($activeOnly) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY name';
        return $this->db->query($sql)->fetchAll();
    }

    public function msoCompanies(): array
    {
        return $this->db->query('SELECT * FROM mso_companies WHERE is_active = 1 ORDER BY name')->fetchAll();
    }

    public function ispCompanies(): array
    {
        return $this->db->query('SELECT * FROM isp_companies WHERE is_active = 1 ORDER BY name')->fetchAll();
    }

    public function documentCategories(): array
    {
        return $this->db->query('SELECT * FROM document_categories WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function followupTypes(): array
    {
        return $this->db->query('SELECT * FROM followup_types WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
    }

    public function serviceAreas(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->db->prepare(
                'SELECT sa.*, s.name AS state_name, d.name AS district_name, c.name AS city_name, at.name AS area_type_name
                 FROM service_areas sa
                 LEFT JOIN states s ON s.id = sa.state_id
                 LEFT JOIN districts d ON d.id = sa.district_id
                 LEFT JOIN cities c ON c.id = sa.city_id
                 LEFT JOIN area_types at ON at.id = sa.area_type_id
                 WHERE sa.is_deleted = 0 AND (sa.area_name LIKE :q OR sa.pincode LIKE :q2)
                 ORDER BY sa.area_name LIMIT 100'
            );
            $q = '%' . $search . '%';
            $stmt->execute(['q' => $q, 'q2' => $q]);
            return $stmt->fetchAll();
        }
        return $this->db->query(
            'SELECT sa.*, s.name AS state_name, d.name AS district_name, c.name AS city_name, at.name AS area_type_name
             FROM service_areas sa
             LEFT JOIN states s ON s.id = sa.state_id
             LEFT JOIN districts d ON d.id = sa.district_id
             LEFT JOIN cities c ON c.id = sa.city_id
             LEFT JOIN area_types at ON at.id = sa.area_type_id
             WHERE sa.is_deleted = 0 ORDER BY sa.area_name LIMIT 500'
        )->fetchAll();
    }

    public function insertSimple(string $table, array $data): int
    {
        $cols = array_keys($data);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            implode(', ', $cols),
            implode(', ', array_map(fn($c) => ':' . $c, $cols))
        );
        $this->db->prepare($sql)->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function setActive(string $table, int $id, bool $active): void
    {
        $allowed = [
            'states', 'districts', 'cities', 'pincodes', 'services', 'mso_companies',
            'isp_companies', 'business_types', 'area_types', 'document_categories',
            'lco_statuses', 'followup_types', 'service_areas',
        ];
        if (!in_array($table, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid table');
        }
        $col = $table === 'service_areas' ? 'status' : 'is_active';
        if ($table === 'service_areas') {
            $this->db->prepare('UPDATE service_areas SET status = :s WHERE id = :id')->execute([
                's' => $active ? 'active' : 'inactive',
                'id' => $id,
            ]);
            return;
        }
        $this->db->prepare("UPDATE {$table} SET is_active = :a WHERE id = :id")->execute([
            'a' => $active ? 1 : 0,
            'id' => $id,
        ]);
    }
}
