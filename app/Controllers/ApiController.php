<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\MasterModel;
use App\Services\Auth;
use App\Services\Csrf;

final class ApiController
{
    public function districts(): void
    {
        AuthMiddleware::handle();
        $stateId = (int) input('state_id');
        $rows = (new MasterModel())->districtsByState($stateId);
        json_response(['data' => $rows]);
    }

    public function cities(): void
    {
        AuthMiddleware::handle();
        $districtId = (int) input('district_id');
        $rows = (new MasterModel())->citiesByDistrict($districtId);
        json_response(['data' => $rows]);
    }

    public function serviceAreaSearch(): void
    {
        AuthMiddleware::handle();
        $q = trim((string) input('q', ''));
        $pincode = preg_replace('/\D+/', '', (string) input('pincode', ''));
        $rows = (new MasterModel())->serviceAreas($q, $pincode !== '' ? $pincode : null);
        json_response(['data' => $rows]);
    }

    public function pincodeSearch(): void
    {
        AuthMiddleware::handle();
        $q = preg_replace('/\D+/', '', (string) input('q', ''));
        $rows = (new MasterModel())->searchPincodes($q);
        json_response(['data' => $rows]);
    }

    public function liveLcoSearch(): void
    {
        AuthMiddleware::handle('lco.view');
        $q = trim((string) input('q', ''));
        $pincode = preg_replace('/\D+/', '', (string) input('pincode', ''));
        $serviceAreaId = (int) input('service_area_id', 0);

        $sql = "SELECT l.id, l.lco_code, l.company_name, l.owner_name, l.primary_mobile,
                       a.pincode, st.name AS status_name, st.color AS status_color,
                       (SELECT sa.area_name FROM lco_service_areas lsa
                        JOIN service_areas sa ON sa.id = lsa.service_area_id
                        WHERE lsa.lco_id = l.id
                        ORDER BY lsa.is_primary DESC, sa.area_name ASC LIMIT 1) AS primary_service_area,
                       (SELECT GROUP_CONCAT(DISTINCT sa2.area_name ORDER BY sa2.area_name SEPARATOR ', ')
                        FROM lco_service_areas lsa2
                        JOIN service_areas sa2 ON sa2.id = lsa2.service_area_id
                        WHERE lsa2.lco_id = l.id) AS service_areas
                FROM lcos l
                LEFT JOIN lco_addresses a ON a.lco_id = l.id
                LEFT JOIN lco_statuses st ON st.id = l.status_id
                WHERE l.is_deleted = 0";
        $params = [];

        if ($pincode !== '') {
            $sql .= ' AND a.pincode = :pincode';
            $params['pincode'] = $pincode;
        }
        if ($serviceAreaId > 0) {
            $sql .= ' AND EXISTS (SELECT 1 FROM lco_service_areas x WHERE x.lco_id = l.id AND x.service_area_id = :said)';
            $params['said'] = $serviceAreaId;
        }
        if ($q !== '') {
            $sql .= ' AND (
                l.company_name LIKE :q OR l.lco_code LIKE :q2 OR l.owner_name LIKE :q3
                OR l.primary_mobile LIKE :q4 OR a.pincode LIKE :q5
                OR EXISTS (
                    SELECT 1 FROM lco_service_areas lsa3
                    JOIN service_areas sa3 ON sa3.id = lsa3.service_area_id
                    WHERE lsa3.lco_id = l.id AND sa3.area_name LIKE :q6
                )
            )';
            $like = '%' . $q . '%';
            $params['q'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
            $params['q6'] = $like;
        }

        $sql .= ' ORDER BY a.pincode ASC, primary_service_area ASC, l.company_name ASC LIMIT 200';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        json_response(['data' => $data, 'count' => count($data)]);
    }

    public function createServiceArea(): void
    {
        AuthMiddleware::handle('service_area.manage');
        Csrf::requireValid();
        $name = trim((string) input('area_name', ''));
        if ($name === '') {
            json_response(['ok' => false, 'message' => 'Area name required'], 422);
        }
        $id = (new MasterModel())->insertSimple('service_areas', [
            'area_name' => $name,
            'area_type_id' => input('area_type_id') ?: null,
            'ward_number' => input('ward_number') ?: null,
            'village_town' => input('village_town') ?: null,
            'city_id' => input('city_id') ?: null,
            'city_other' => input('city_other') ?: null,
            'block_name' => input('block_name') ?: null,
            'district_id' => input('district_id') ?: null,
            'district_other' => input('district_other') ?: null,
            'state_id' => input('state_id') ?: null,
            'state_other' => input('state_other') ?: null,
            'pincode' => input('pincode') ?: null,
            'status' => 'active',
            'notes' => input('notes') ?: null,
            'created_by' => Auth::instance()->id(),
        ]);
        json_response(['ok' => true, 'id' => $id, 'area_name' => $name]);
    }
}