<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\LcoModel;
use App\Models\MasterModel;
use App\Models\UserModel;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;
use App\Validators\Validator;

final class LcoController
{
    private LcoModel $lcos;
    private MasterModel $masters;

    public function __construct()
    {
        $this->lcos = new LcoModel();
        $this->masters = new MasterModel();
    }

    public function index(): void
    {
        AuthMiddleware::handle('lco.view');
        $filters = [
            'lco_code' => trim((string) input('lco_code', '')),
            'company_name' => trim((string) input('company_name', '')),
            'mobile' => trim((string) input('mobile', '')),
            'state_id' => input('state_id'),
            'district_id' => input('district_id'),
            'city_id' => input('city_id'),
            'pincode' => trim((string) input('pincode', '')),
            'service_area_id' => input('service_area_id'),
            'service_id' => input('service_id'),
            'mso' => trim((string) input('mso', '')),
            'isp' => trim((string) input('isp', '')),
            'status_id' => input('status_id'),
            'verification_status' => input('verification_status'),
            'reg_expiry_from' => input('reg_expiry_from'),
            'reg_expiry_to' => input('reg_expiry_to'),
            'licence_expiry_from' => input('licence_expiry_from'),
            'licence_expiry_to' => input('licence_expiry_to'),
            'created_by' => input('created_by'),
            'created_from' => input('created_from'),
            'created_to' => input('created_to'),
            'updated_from' => input('updated_from'),
            'updated_to' => input('updated_to'),
            'show_deleted' => input('show_deleted'),
            'profile_stage' => input('profile_stage'),
        ];

        if (Auth::instance()->roleSlug() === 'data_entry') {
            $filters['assigned_to_me'] = 1;
            $filters['user_id'] = Auth::instance()->id();
        }

        $page = max(1, (int) input('page', 1));
        $perPage = (int) setting('records_per_page', 25);
        $result = $this->lcos->search($filters, $page, $perPage);

        view('lcos/index', [
            'title' => 'LCO Directory',
            'result' => $result,
            'filters' => $filters,
            'states' => $this->masters->states(),
            'statuses' => $this->masters->statuses(),
            'services' => $this->masters->services(),
            'serviceAreas' => $this->masters->serviceAreas(),
            'users' => (new UserModel())->allActive(),
            'districts' => !empty($filters['state_id']) ? $this->masters->districtsByState((int) $filters['state_id']) : [],
            'cities' => !empty($filters['district_id']) ? $this->masters->citiesByDistrict((int) $filters['district_id']) : [],
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::handle('lco.create');
        // Default entry point is quick first-call form
        redirect('lcos/quick-add');
    }

    public function quickAdd(): void
    {
        AuthMiddleware::handle('lco.create');
        view('lcos/quick_add', array_merge($this->formData(), [
            'title' => 'Quick Add LCO (First Call)',
            'duplicates' => [],
            'old' => $_SESSION['_old'] ?? [],
        ]));
        unset($_SESSION['_old']);
    }

    public function storeQuick(): void
    {
        AuthMiddleware::handle('lco.create');
        Csrf::requireValid();

        $company = trim((string) input('company_name', ''));
        $contact = trim((string) input('contact_name', ''));
        $mobile = preg_replace('/\s+/', '', (string) input('primary_mobile', ''));
        $whatsapp = preg_replace('/\s+/', '', (string) input('whatsapp_number', ''));
        $pincode = trim((string) input('pincode', ''));
        $locality = trim((string) input('locality', ''));
        $remarks = trim((string) input('remarks', ''));
        $serviceAreaId = (int) input('service_area_id', 0);
        $newAreaName = trim((string) input('new_area_name', ''));
        $interestedServices = $_POST['service_ids'] ?? [];

        $v = new Validator([
            'company_name' => $company,
            'contact_name' => $contact,
            'primary_mobile' => $mobile,
            'whatsapp_number' => $whatsapp,
            'pincode' => $pincode,
        ]);
        $v->required('company_name', 'LCO / company name')
            ->required('contact_name', 'Contact person name')
            ->required('primary_mobile', 'Mobile number')
            ->mobile('primary_mobile', 'Mobile number', false)
            ->mobile('whatsapp_number', 'WhatsApp number')
            ->required('pincode', 'PIN code')
            ->pincode('pincode', 'PIN code', false);

        $errors = array_values($v->errors());
        if ($serviceAreaId <= 0 && $newAreaName === '') {
            $errors[] = 'Select a service area or enter a new area name.';
        }
        if ($errors) {
            $_SESSION['_old'] = $_POST;
            flash('error', implode(' ', $errors));
            redirect('lcos/quick-add');
        }

        // Resolve / create service area
        if ($serviceAreaId <= 0 && $newAreaName !== '') {
            $pinRow = db()->prepare('SELECT state_id, district_id, city_id FROM pincodes WHERE pincode = :p LIMIT 1');
            $pinRow->execute(['p' => $pincode]);
            $pin = $pinRow->fetch() ?: [];
            $serviceAreaId = $this->masters->insertSimple('service_areas', [
                'area_name' => $newAreaName,
                'area_type_id' => null,
                'city_id' => $pin['city_id'] ?? null,
                'district_id' => $pin['district_id'] ?? null,
                'state_id' => $pin['state_id'] ?? (input('state_id') ?: null),
                'pincode' => $pincode,
                'status' => 'active',
                'notes' => 'Created from first-call quick add',
                'created_by' => Auth::instance()->id(),
            ]);
        }

        $pinMeta = db()->prepare('SELECT state_id, district_id, city_id FROM pincodes WHERE pincode = :p LIMIT 1');
        $pinMeta->execute(['p' => $pincode]);
        $pinInfo = $pinMeta->fetch() ?: [];

        $leadStatus = (int) db()->query("SELECT id FROM lco_statuses WHERE slug='lead' LIMIT 1")->fetchColumn();
        $uid = (int) Auth::instance()->id();

        $payload = [
            'basic' => [
                'company_name' => $company,
                'legal_name' => '',
                'owner_name' => $contact,
                'primary_contact_name' => $contact,
                'contact_designation' => trim((string) input('contact_designation', '')) ?: 'Contact',
                'primary_mobile' => $mobile,
                'alternate_mobile' => '',
                'whatsapp_number' => $whatsapp ?: $mobile,
                'landline_number' => '',
                'email' => trim((string) input('email', '')),
                'alternate_email' => '',
                'website' => '',
                'preferred_communication' => $whatsapp ? 'whatsapp' : 'mobile',
                'operator_type' => input('operator_type') ?: 'independent_lco',
                'mso_id' => null,
                'isp_id' => null,
                'mso_name_other' => '',
                'isp_name_other' => '',
                'status_id' => $leadStatus ?: null,
                'status_reason' => 'First call – basic information only',
                'verification_status' => 'pending',
                'risk_level' => 'low',
                'priority' => input('priority') ?: 'normal',
                'assigned_to' => $uid,
                'remarks' => trim($remarks . "\n[First-call basic record – detailed info pending]"),
                'profile_stage' => 'basic',
            ],
            'address' => [
                'address_line1' => 'Address pending (first call)',
                'address_line2' => '',
                'landmark' => '',
                'locality' => $locality,
                'village_town' => '',
                'city_id' => $pinInfo['city_id'] ?? (input('city_id') ?: null),
                'city_other' => '',
                'block_name' => '',
                'district_id' => $pinInfo['district_id'] ?? (input('district_id') ?: null),
                'district_other' => '',
                'state_id' => $pinInfo['state_id'] ?? (input('state_id') ?: null),
                'state_other' => '',
                'pincode' => $pincode,
                'country' => 'India',
                'latitude' => '',
                'longitude' => '',
                'maps_url' => '',
            ],
            'business' => [
                'business_type_id' => null, 'year_started' => null, 'gst_registered' => 0,
                'gstin' => '', 'pan' => '', 'tan' => '', 'udyam_number' => '',
                'lco_registration_number' => '', 'postal_registration_number' => '',
                'registration_authority' => '', 'registration_date' => null, 'registration_expiry' => null,
                'licence_number' => '', 'licence_issue_date' => null, 'licence_expiry_date' => null,
                'billing_name' => '', 'billing_address' => '',
                'bank_account_name' => '', 'bank_name' => '', 'bank_account_number' => '',
                'bank_ifsc' => '', 'bank_branch' => '',
            ],
            'network' => [
                'headend_name' => '', 'network_type' => null,
                'est_cable_subscribers' => 0, 'est_broadband_subscribers' => 0, 'est_total_subscribers' => 0,
                'active_connections' => 0, 'inactive_connections' => 0, 'employee_count' => 0, 'field_teams' => 0,
                'office_opening_time' => null, 'office_closing_time' => null,
                'emergency_contact' => '', 'service_support_number' => '',
                'billing_cycle' => '', 'collection_method' => '', 'monthly_turnover_range' => '', 'remarks' => '',
            ],
            'contacts' => [[
                'name' => $contact,
                'designation' => trim((string) input('contact_designation', '')) ?: 'Contact',
                'department' => '',
                'primary_mobile' => $mobile,
                'alternate_mobile' => '',
                'whatsapp_number' => $whatsapp ?: $mobile,
                'email' => trim((string) input('email', '')),
                'address' => '',
                'contact_type' => 'owner',
                'is_primary' => 1,
                'is_active' => 1,
                'notes' => 'Captured on first call',
            ]],
            'service_areas' => [[
                'service_area_id' => $serviceAreaId,
                'is_primary' => 1,
                'service_start_date' => '',
                'approx_subscribers' => (int) input('approx_subscribers', 0),
                'is_active' => 1,
                'notes' => 'From first call',
                'services' => $interestedServices,
            ]],
            'services' => $interestedServices,
        ];

        $duplicates = $this->lcos->findDuplicates(array_merge($payload['basic'], $payload['address']));
        if ($duplicates && empty($_POST['confirm_duplicate'])) {
            $_SESSION['_old'] = $_POST;
            view('lcos/quick_add', array_merge($this->formData(), [
                'title' => 'Quick Add LCO (First Call)',
                'duplicates' => $duplicates,
                'old' => $_POST,
            ]));
            return;
        }

        try {
            $id = $this->lcos->createFull($payload, $uid);
            $lco = $this->lcos->find($id);
            AuditLog::write('lco_create', 'lco', (string) $id, null, [
                'lco_code' => $lco['lco_code'],
                'profile_stage' => 'basic',
                'source' => 'quick_add',
            ]);
            unset($_SESSION['_old']);
            flash('success', 'Basic LCO saved: ' . $lco['lco_code'] . '. Detailed business info can be added later.');
            redirect('lcos/view/' . $id);
        } catch (\Throwable $e) {
            $_SESSION['_old'] = $_POST;
            flash('error', 'Could not save. ' . (config('app.debug') ? $e->getMessage() : 'Please try again.'));
            redirect('lcos/quick-add');
        }
    }

    public function createFullForm(): void
    {
        AuthMiddleware::handle('lco.create');
        $this->renderForm();
    }

    public function store(): void
    {
        AuthMiddleware::handle('lco.create');
        Csrf::requireValid();
        $payload = $this->collectPayload();
        $payload['basic']['profile_stage'] = 'detailed';
        $errors = $this->validatePayload($payload);
        $duplicates = $this->lcos->findDuplicates(array_merge($payload['basic'], $payload['business'], $payload['address']));

        if ($errors) {
            $_SESSION['_old'] = $_POST;
            flash('error', implode(' ', $errors));
            redirect('lcos/full-create');
        }

        if ($duplicates && empty($_POST['confirm_duplicate'])) {
            $_SESSION['_old'] = $_POST;
            view('lcos/form', array_merge($this->formData(), [
                'title' => 'Add Full LCO Details',
                'mode' => 'create',
                'lco' => null,
                'duplicates' => $duplicates,
                'old' => $_POST,
            ]));
            return;
        }

        try {
            $id = $this->lcos->createFull($payload, (int) Auth::instance()->id());
            $lco = $this->lcos->find($id);
            AuditLog::write('lco_create', 'lco', (string) $id, null, ['lco_code' => $lco['lco_code'], 'profile_stage' => 'detailed']);
            unset($_SESSION['_old']);
            flash('success', 'LCO created successfully. Code: ' . $lco['lco_code']);
            redirect('lcos/view/' . $id);
        } catch (\Throwable $e) {
            $_SESSION['_old'] = $_POST;
            flash('error', 'Failed to save LCO. ' . (config('app.debug') ? $e->getMessage() : 'Please try again.'));
            redirect('lcos/full-create');
        }
    }

    public function edit(string $id): void
    {
        AuthMiddleware::handle('lco.edit');
        $lco = $this->lcos->find((int) $id);
        if (!$lco) {
            abort(404, 'LCO not found');
        }
        $this->assertCanEdit($lco);
        $this->renderForm($lco);
    }

    public function update(string $id): void
    {
        AuthMiddleware::handle('lco.edit');
        Csrf::requireValid();
        $lco = $this->lcos->find((int) $id);
        if (!$lco) {
            abort(404, 'LCO not found');
        }
        $this->assertCanEdit($lco);

        $payload = $this->collectPayload();
        // Completing/editing via full form marks the record as detailed
        $payload['basic']['profile_stage'] = 'detailed';
        $errors = $this->validatePayload($payload);
        if ($errors) {
            flash('error', implode(' ', $errors));
            redirect('lcos/edit/' . $id);
        }

        $duplicates = $this->lcos->findDuplicates(
            array_merge($payload['basic'], $payload['business'], $payload['address']),
            (int) $id
        );
        if ($duplicates && empty($_POST['confirm_duplicate'])) {
            view('lcos/form', array_merge($this->formData(), [
                'title' => 'Edit LCO',
                'mode' => 'edit',
                'lco' => $lco,
                'address' => $this->lcos->getAddress((int) $id),
                'business' => $this->lcos->getBusiness((int) $id),
                'network' => $this->lcos->getNetwork((int) $id),
                'contacts' => $this->lcos->getContacts((int) $id),
                'serviceAreasLinked' => $this->lcos->getServiceAreas((int) $id),
                'servicesLinked' => array_column($this->lcos->getServices((int) $id), 'service_id'),
                'duplicates' => $duplicates,
                'old' => $_POST,
            ]));
            return;
        }

        try {
            $this->lcos->updateFull((int) $id, $payload, (int) Auth::instance()->id());
            AuditLog::write('lco_edit', 'lco', $id, null, ['company_name' => $payload['basic']['company_name']]);
            flash('success', 'LCO updated successfully.');
            redirect('lcos/view/' . $id);
        } catch (\Throwable $e) {
            flash('error', 'Update failed. ' . (config('app.debug') ? $e->getMessage() : ''));
            redirect('lcos/edit/' . $id);
        }
    }

    public function show(string $id): void
    {
        AuthMiddleware::handle('lco.view');
        $lco = $this->lcos->find((int) $id, can('lco.restore'));
        if (!$lco) {
            abort(404, 'LCO not found');
        }
        if (Auth::instance()->roleSlug() === 'data_entry') {
            $uid = Auth::instance()->id();
            if ((int) $lco['created_by'] !== $uid && (int) $lco['assigned_to'] !== $uid) {
                abort(403, 'You do not have access to this record.');
            }
        }

        $nav = $this->lcos->adjacentIds((int) $id);
        view('lcos/profile', [
            'title' => $lco['company_name'],
            'lco' => $lco,
            'address' => $this->lcos->getAddress((int) $id),
            'business' => $this->lcos->getBusiness((int) $id),
            'network' => $this->lcos->getNetwork((int) $id),
            'contacts' => $this->lcos->getContacts((int) $id),
            'serviceAreas' => $this->lcos->getServiceAreas((int) $id),
            'services' => $this->lcos->getServices((int) $id),
            'documents' => $this->lcos->getDocuments((int) $id),
            'interactions' => $this->lcos->getInteractions((int) $id),
            'followups' => $this->lcos->getFollowups((int) $id),
            'statusHistory' => $this->lcos->getStatusHistory((int) $id),
            'activity' => $this->activityForLco((int) $id),
            'prevId' => $nav['prev'],
            'nextId' => $nav['next'],
            'statuses' => $this->masters->statuses(),
            'docCategories' => $this->masters->documentCategories(),
            'followupTypes' => $this->masters->followupTypes(),
            'users' => (new UserModel())->allActive(),
            'canSensitive' => can('lco.sensitive'),
        ]);
    }

    public function printProfile(string $id): void
    {
        AuthMiddleware::handle('lco.view');
        $lco = $this->lcos->find((int) $id);
        if (!$lco) {
            abort(404);
        }
        view('lcos/print', [
            'title' => 'Print - ' . $lco['company_name'],
            'lco' => $lco,
            'address' => $this->lcos->getAddress((int) $id),
            'business' => $this->lcos->getBusiness((int) $id),
            'network' => $this->lcos->getNetwork((int) $id),
            'contacts' => $this->lcos->getContacts((int) $id),
            'serviceAreas' => $this->lcos->getServiceAreas((int) $id),
            'services' => $this->lcos->getServices((int) $id),
            'canSensitive' => can('lco.sensitive'),
        ], 'layouts/print');
    }

    public function changeStatus(string $id): void
    {
        AuthMiddleware::handle('lco.status');
        Csrf::requireValid();
        $statusId = (int) input('status_id');
        $reason = trim((string) input('status_reason', ''));
        $this->lcos->changeStatus((int) $id, $statusId, $reason, (int) Auth::instance()->id());
        AuditLog::write('status_change', 'lco', $id, null, ['status_id' => $statusId, 'reason' => $reason]);
        flash('success', 'Status updated.');
        redirect('lcos/view/' . $id);
    }

    public function archive(string $id): void
    {
        AuthMiddleware::handle('lco.delete');
        Csrf::requireValid();
        $this->lcos->softDelete((int) $id, (int) Auth::instance()->id());
        AuditLog::write('archive', 'lco', $id);
        flash('success', 'LCO archived.');
        redirect('lcos');
    }

    public function restore(string $id): void
    {
        AuthMiddleware::handle('lco.restore');
        Csrf::requireValid();
        $this->lcos->restore((int) $id, (int) Auth::instance()->id());
        AuditLog::write('restore', 'lco', $id);
        flash('success', 'LCO restored.');
        redirect('lcos/view/' . $id);
    }

    public function purge(string $id): void
    {
        AuthMiddleware::handle('lco.purge');
        Csrf::requireValid();
        if (!Auth::instance()->isSuperAdmin()) {
            abort(403);
        }
        $this->lcos->purge((int) $id);
        AuditLog::write('permanent_deletion', 'lco', $id);
        flash('success', 'LCO permanently deleted.');
        redirect('lcos');
    }

    public function checkDuplicates(): void
    {
        AuthMiddleware::handle('lco.create');
        $data = [
            'company_name' => trim((string) input('company_name', '')),
            'primary_mobile' => trim((string) input('primary_mobile', '')),
            'whatsapp_number' => trim((string) input('whatsapp_number', '')),
            'email' => trim((string) input('email', '')),
            'gstin' => trim((string) input('gstin', '')),
            'pan' => trim((string) input('pan', '')),
            'lco_registration_number' => trim((string) input('lco_registration_number', '')),
            'address_line1' => trim((string) input('address_line1', '')),
            'pincode' => trim((string) input('pincode', '')),
        ];
        $exclude = input('exclude_id') ? (int) input('exclude_id') : null;
        json_response(['duplicates' => $this->lcos->findDuplicates($data, $exclude)]);
    }

    private function renderForm(?array $lco = null): void
    {
        $id = $lco['id'] ?? null;
        view('lcos/form', array_merge($this->formData(), [
            'title' => $lco ? ((($lco['profile_stage'] ?? '') === 'basic') ? 'Complete LCO Details' : 'Edit LCO') : 'Add Full LCO Details',
            'mode' => $lco ? 'edit' : 'create',
            'lco' => $lco,
            'address' => $id ? $this->lcos->getAddress((int) $id) : null,
            'business' => $id ? $this->lcos->getBusiness((int) $id) : null,
            'network' => $id ? $this->lcos->getNetwork((int) $id) : null,
            'contacts' => $id ? $this->lcos->getContacts((int) $id) : [],
            'serviceAreasLinked' => $id ? $this->lcos->getServiceAreas((int) $id) : [],
            'servicesLinked' => $id ? array_column($this->lcos->getServices((int) $id), 'service_id') : [],
            'duplicates' => [],
            'old' => $_SESSION['_old'] ?? [],
        ]));
        unset($_SESSION['_old']);
    }

    private function formData(): array
    {
        return [
            'states' => $this->masters->states(),
            'statuses' => $this->masters->statuses(),
            'businessTypes' => $this->masters->businessTypes(),
            'services' => $this->masters->services(),
            'serviceAreas' => $this->masters->serviceAreas(),
            'msoCompanies' => $this->masters->msoCompanies(),
            'ispCompanies' => $this->masters->ispCompanies(),
            'users' => (new UserModel())->allActive(),
            'areaTypes' => $this->masters->areaTypes(),
        ];
    }

    private function collectPayload(): array
    {
        $contacts = [];
        foreach ($_POST['contacts'] ?? [] as $c) {
            if (!empty($c['name'])) {
                $contacts[] = $c;
            }
        }
        $areas = [];
        foreach ($_POST['service_areas'] ?? [] as $a) {
            if (!empty($a['service_area_id'])) {
                $areas[] = $a;
            }
        }

        return [
            'basic' => [
                'company_name' => trim((string) input('company_name', '')),
                'legal_name' => trim((string) input('legal_name', '')),
                'owner_name' => trim((string) input('owner_name', '')),
                'primary_contact_name' => trim((string) input('primary_contact_name', '')),
                'contact_designation' => trim((string) input('contact_designation', '')),
                'primary_mobile' => preg_replace('/\s+/', '', (string) input('primary_mobile', '')),
                'alternate_mobile' => preg_replace('/\s+/', '', (string) input('alternate_mobile', '')),
                'whatsapp_number' => preg_replace('/\s+/', '', (string) input('whatsapp_number', '')),
                'landline_number' => trim((string) input('landline_number', '')),
                'email' => trim((string) input('email', '')),
                'alternate_email' => trim((string) input('alternate_email', '')),
                'website' => trim((string) input('website', '')),
                'preferred_communication' => input('preferred_communication', 'mobile'),
                'operator_type' => input('operator_type', 'independent_lco'),
                'mso_id' => input('mso_id') ?: null,
                'isp_id' => input('isp_id') ?: null,
                'mso_name_other' => trim((string) input('mso_name_other', '')),
                'isp_name_other' => trim((string) input('isp_name_other', '')),
                'status_id' => input('status_id') ?: null,
                'status_reason' => trim((string) input('status_reason', '')),
                'verification_status' => input('verification_status', 'pending'),
                'risk_level' => input('risk_level', 'low'),
                'priority' => input('priority', 'normal'),
                'assigned_to' => input('assigned_to') ?: null,
                'remarks' => trim((string) input('remarks', '')),
            ],
            'address' => [
                'address_line1' => trim((string) input('address_line1', '')),
                'address_line2' => trim((string) input('address_line2', '')),
                'landmark' => trim((string) input('landmark', '')),
                'locality' => trim((string) input('locality', '')),
                'village_town' => trim((string) input('village_town', '')),
                'city_id' => input('city_id') ?: null,
                'city_other' => trim((string) input('city_other', '')),
                'block_name' => trim((string) input('block_name', '')),
                'district_id' => input('district_id') ?: null,
                'district_other' => trim((string) input('district_other', '')),
                'state_id' => input('state_id') ?: null,
                'state_other' => trim((string) input('state_other', '')),
                'pincode' => trim((string) input('pincode', '')),
                'country' => trim((string) input('country', 'India')),
                'latitude' => trim((string) input('latitude', '')),
                'longitude' => trim((string) input('longitude', '')),
                'maps_url' => trim((string) input('maps_url', '')),
            ],
            'business' => [
                'business_type_id' => input('business_type_id') ?: null,
                'year_started' => input('year_started') ?: null,
                'gst_registered' => input('gst_registered'),
                'gstin' => trim((string) input('gstin', '')),
                'pan' => trim((string) input('pan', '')),
                'tan' => trim((string) input('tan', '')),
                'udyam_number' => trim((string) input('udyam_number', '')),
                'lco_registration_number' => trim((string) input('lco_registration_number', '')),
                'postal_registration_number' => trim((string) input('postal_registration_number', '')),
                'registration_authority' => trim((string) input('registration_authority', '')),
                'registration_date' => input('registration_date') ?: null,
                'registration_expiry' => input('registration_expiry') ?: null,
                'licence_number' => trim((string) input('licence_number', '')),
                'licence_issue_date' => input('licence_issue_date') ?: null,
                'licence_expiry_date' => input('licence_expiry_date') ?: null,
                'billing_name' => trim((string) input('billing_name', '')),
                'billing_address' => trim((string) input('billing_address', '')),
                'bank_account_name' => trim((string) input('bank_account_name', '')),
                'bank_name' => trim((string) input('bank_name', '')),
                'bank_account_number' => trim((string) input('bank_account_number', '')),
                'bank_ifsc' => trim((string) input('bank_ifsc', '')),
                'bank_branch' => trim((string) input('bank_branch', '')),
            ],
            'network' => [
                'headend_name' => trim((string) input('headend_name', '')),
                'network_type' => input('network_type') ?: null,
                'est_cable_subscribers' => input('est_cable_subscribers', 0),
                'est_broadband_subscribers' => input('est_broadband_subscribers', 0),
                'est_total_subscribers' => input('est_total_subscribers', 0),
                'active_connections' => input('active_connections', 0),
                'inactive_connections' => input('inactive_connections', 0),
                'employee_count' => input('employee_count', 0),
                'field_teams' => input('field_teams', 0),
                'office_opening_time' => input('office_opening_time') ?: null,
                'office_closing_time' => input('office_closing_time') ?: null,
                'emergency_contact' => trim((string) input('emergency_contact', '')),
                'service_support_number' => trim((string) input('service_support_number', '')),
                'billing_cycle' => trim((string) input('billing_cycle', '')),
                'collection_method' => trim((string) input('collection_method', '')),
                'monthly_turnover_range' => trim((string) input('monthly_turnover_range', '')),
                'remarks' => trim((string) input('network_remarks', '')),
            ],
            'contacts' => $contacts,
            'service_areas' => $areas,
            'services' => $_POST['service_ids'] ?? [],
        ];
    }

    private function validatePayload(array $payload): array
    {
        $v = new Validator(array_merge($payload['basic'], $payload['address'], $payload['business']));
        $v->required('company_name', 'LCO/Company name')
            ->required('owner_name', 'Owner name')
            ->required('primary_mobile', 'Primary mobile')
            ->mobile('primary_mobile', 'Primary mobile', false)
            ->mobile('alternate_mobile', 'Alternate mobile')
            ->mobile('whatsapp_number', 'WhatsApp number')
            ->email('email', 'Email')
            ->email('alternate_email', 'Alternate email')
            ->required('address_line1', 'Address line 1')
            ->pincode('pincode', 'PIN code')
            ->pan('pan', 'PAN')
            ->gstin('gstin', 'GSTIN');
        return array_values($v->errors());
    }

    private function assertCanEdit(array $lco): void
    {
        if (Auth::instance()->roleSlug() === 'data_entry') {
            $uid = Auth::instance()->id();
            if ((int) $lco['created_by'] !== $uid && (int) $lco['assigned_to'] !== $uid) {
                abort(403, 'You can only edit records created or assigned to you.');
            }
        }
    }

    private function activityForLco(int $lcoId): array
    {
        $stmt = db()->prepare(
            "SELECT * FROM activity_logs WHERE module='lco' AND record_id=:id ORDER BY created_at DESC LIMIT 50"
        );
        $stmt->execute(['id' => (string) $lcoId]);
        return $stmt->fetchAll();
    }
}
