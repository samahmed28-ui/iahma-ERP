<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\MasterModel;
use App\Services\Auth;
use App\Services\Csrf;

final class MasterController
{
    public function index(): void
    {
        AuthMiddleware::handle('master.manage');
        $m = new MasterModel();
        view('masters/index', [
            'title' => 'Master Data',
            'states' => $m->states(false),
            'services' => $m->services(false),
            'mso' => $m->msoCompanies(),
            'isp' => $m->ispCompanies(),
            'areaTypes' => $m->areaTypes(),
            'businessTypes' => $m->businessTypes(),
            'docCategories' => $m->documentCategories(),
            'statuses' => $m->statuses(),
            'followupTypes' => $m->followupTypes(),
            'serviceAreas' => $m->serviceAreas(),
        ]);
    }

    public function storeState(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        if ($name) {
            (new MasterModel())->insertSimple('states', [
                'name' => $name,
                'code' => trim((string) input('code', '')) ?: null,
                'is_ut' => input('is_ut') ? 1 : 0,
            ]);
            flash('success', 'State added.');
        }
        redirect('masters');
    }

    public function storeDistrict(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        $stateId = (int) input('state_id');
        if ($name && $stateId) {
            (new MasterModel())->insertSimple('districts', ['name' => $name, 'state_id' => $stateId]);
            flash('success', 'District added.');
        }
        redirect('masters');
    }

    public function storeCity(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        $districtId = (int) input('district_id');
        if ($name && $districtId) {
            (new MasterModel())->insertSimple('cities', ['name' => $name, 'district_id' => $districtId]);
            flash('success', 'City added.');
        }
        redirect('masters');
    }

    public function storeService(): void
    {
        AuthMiddleware::handle('service.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        if ($name) {
            (new MasterModel())->insertSimple('services', [
                'name' => $name,
                'category' => trim((string) input('category', '')) ?: null,
                'description' => trim((string) input('description', '')) ?: null,
            ]);
            flash('success', 'Service added.');
        }
        redirect('masters');
    }

    public function storeMso(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        if ($name) {
            (new MasterModel())->insertSimple('mso_companies', [
                'name' => $name,
                'code' => trim((string) input('code', '')) ?: null,
                'contact_person' => trim((string) input('contact_person', '')) ?: null,
                'mobile' => trim((string) input('mobile', '')) ?: null,
            ]);
            flash('success', 'MSO added.');
        }
        redirect('masters');
    }

    public function storeIsp(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $name = trim((string) input('name', ''));
        if ($name) {
            (new MasterModel())->insertSimple('isp_companies', [
                'name' => $name,
                'code' => trim((string) input('code', '')) ?: null,
                'contact_person' => trim((string) input('contact_person', '')) ?: null,
                'mobile' => trim((string) input('mobile', '')) ?: null,
            ]);
            flash('success', 'ISP added.');
        }
        redirect('masters');
    }

    public function storeServiceArea(): void
    {
        AuthMiddleware::handle('service_area.manage');
        Csrf::requireValid();
        $name = trim((string) input('area_name', ''));
        if ($name) {
            (new MasterModel())->insertSimple('service_areas', [
                'area_name' => $name,
                'area_type_id' => input('area_type_id') ?: null,
                'ward_number' => input('ward_number') ?: null,
                'village_town' => input('village_town') ?: null,
                'city_id' => input('city_id') ?: null,
                'district_id' => input('district_id') ?: null,
                'state_id' => input('state_id') ?: null,
                'pincode' => input('pincode') ?: null,
                'status' => 'active',
                'notes' => input('notes') ?: null,
                'created_by' => Auth::instance()->id(),
            ]);
            flash('success', 'Service area added.');
        }
        redirect('masters');
    }

    public function storePincode(): void
    {
        AuthMiddleware::handle('master.manage');
        Csrf::requireValid();
        $pin = trim((string) input('pincode', ''));
        if (preg_match('/^[1-9][0-9]{5}$/', $pin)) {
            (new MasterModel())->insertSimple('pincodes', [
                'pincode' => $pin,
                'state_id' => input('state_id') ?: null,
                'district_id' => input('district_id') ?: null,
                'city_id' => input('city_id') ?: null,
                'locality' => trim((string) input('locality', '')) ?: null,
            ]);
            flash('success', 'PIN code added.');
        } else {
            flash('error', 'Invalid PIN code.');
        }
        redirect('masters');
    }
}
