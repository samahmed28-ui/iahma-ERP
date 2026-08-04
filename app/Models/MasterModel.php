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

    public function serviceAreas(string $search = '', ?string $pincode = null): array
    {
        $where = ['sa.is_deleted = 0'];
        $params = [];

        if ($search !== '') {
            $where[] = '(sa.area_name LIKE :q OR sa.pincode LIKE :q2)';
            $params['q'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
        }

        if ($pincode !== null && $pincode !== '') {
            $where[] = '(sa.pincode = :pin OR EXISTS (
                SELECT 1 FROM lco_service_areas lsa
                JOIN lcos l ON l.id = lsa.lco_id AND l.is_deleted = 0
                JOIN lco_addresses a ON a.lco_id = l.id
                WHERE lsa.service_area_id = sa.id AND a.pincode = :pin2
            ))';
            $params['pin'] = $pincode;
            $params['pin2'] = $pincode;
        }

        $sql = 'SELECT sa.*, s.name AS state_name, d.name AS district_name, c.name AS city_name, at.name AS area_type_name,
                       (SELECT COUNT(DISTINCT lsa2.lco_id)
                        FROM lco_service_areas lsa2
                        JOIN lcos l2 ON l2.id = lsa2.lco_id AND l2.is_deleted = 0
                        WHERE lsa2.service_area_id = sa.id) AS lco_count
                FROM service_areas sa
                LEFT JOIN states s ON s.id = sa.state_id
                LEFT JOIN districts d ON d.id = sa.district_id
                LEFT JOIN cities c ON c.id = sa.city_id
                LEFT JOIN area_types at ON at.id = sa.area_type_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY sa.area_name LIMIT 500';

        if ($params) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        return $this->db->query($sql)->fetchAll();
    }

    public function searchPincodes(string $q = ''): array
    {
        $sql = "SELECT pincode, COUNT(*) AS lco_count FROM (
                    SELECT a.pincode FROM lco_addresses a
                    JOIN lcos l ON l.id = a.lco_id AND l.is_deleted = 0
                    WHERE a.pincode IS NOT NULL AND a.pincode <> ''
                    UNION ALL
                    SELECT p.pincode FROM pincodes p WHERE p.is_active = 1 AND p.pincode IS NOT NULL
                ) x
                WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= ' AND pincode LIKE :q';
            $params['q'] = $q . '%';
        }
        $sql .= ' GROUP BY pincode ORDER BY pincode ASC LIMIT 50';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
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
