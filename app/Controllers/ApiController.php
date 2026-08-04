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
        $rows = (new MasterModel())->serviceAreas($q);
        json_response(['data' => $rows]);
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