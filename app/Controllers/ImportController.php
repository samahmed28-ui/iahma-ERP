<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\LcoModel;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;
use App\Validators\Validator;

final class ImportController
{
    public function index(): void
    {
        AuthMiddleware::handle('import.run');
        $history = db()->query(
            'SELECT i.*, u.full_name FROM import_history i LEFT JOIN users u ON u.id=i.imported_by ORDER BY i.id DESC LIMIT 50'
        )->fetchAll();
        view('import/index', [
            'title' => 'CSV Import',
            'history' => $history,
            'preview' => $_SESSION['import_preview'] ?? null,
        ]);
    }

    public function template(): void
    {
        AuthMiddleware::handle('import.run');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="lco_import_template.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, [
            'company_name', 'legal_name', 'owner_name', 'primary_contact_name', 'primary_mobile',
            'alternate_mobile', 'whatsapp_number', 'email', 'address_line1', 'address_line2',
            'city', 'district', 'state', 'pincode', 'gstin', 'pan', 'operator_type', 'status',
            'est_total_subscribers', 'remarks',
        ]);
        fputcsv($out, [
            'Demo Cable Network', 'Demo Cable Network Pvt Ltd', 'Ramesh Kumar', 'Ramesh Kumar', '9876543210',
            '', '9876543210', 'demo@example.com', '12 Main Road', '',
            'Lucknow', 'Lucknow', 'Uttar Pradesh', '226001', '', 'ABCDE1234F', 'independent_lco', 'Active',
            '500', 'DEMO DATA',
        ]);
        fclose($out);
        exit;
    }

    public function upload(): void
    {
        AuthMiddleware::handle('import.run');
        Csrf::requireValid();
        if (empty($_FILES['csv_file']['tmp_name'])) {
            flash('error', 'Please upload a CSV file.');
            redirect('import');
        }

        $original = $_FILES['csv_file']['name'];
        $storedName = 'import_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.csv';
        $path = STORAGE_PATH . '/imports/' . $storedName;
        if (!move_uploaded_file($_FILES['csv_file']['tmp_name'], $path)) {
            flash('error', 'Unable to store uploaded file.');
            redirect('import');
        }

        $fh = fopen($path, 'r');
        $headers = fgetcsv($fh);
        if (!$headers) {
            flash('error', 'Empty CSV file.');
            redirect('import');
        }
        $headers = array_map(fn($h) => strtolower(trim((string) $h)), $headers);

        $valid = [];
        $invalid = [];
        $duplicates = [];
        $rowNum = 1;
        $lcoModel = new LcoModel();

        while (($row = fgetcsv($fh)) !== false) {
            $rowNum++;
            if (count(array_filter($row, fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $data = [];
            foreach ($headers as $i => $h) {
                $data[$h] = trim((string) ($row[$i] ?? ''));
            }
            $v = new Validator($data);
            $v->required('company_name', 'Company name')
                ->required('owner_name', 'Owner name')
                ->required('primary_mobile', 'Primary mobile')
                ->mobile('primary_mobile', 'Primary mobile', false)
                ->email('email', 'Email')
                ->pincode('pincode', 'PIN code')
                ->pan('pan', 'PAN')
                ->gstin('gstin', 'GSTIN');

            if ($v->fails()) {
                $invalid[] = ['row' => $rowNum, 'data' => $data, 'errors' => array_values($v->errors())];
                continue;
            }

            $dupes = $lcoModel->findDuplicates([
                'company_name' => $data['company_name'],
                'primary_mobile' => $data['primary_mobile'],
                'email' => $data['email'] ?? '',
                'gstin' => $data['gstin'] ?? '',
                'pan' => $data['pan'] ?? '',
                'address_line1' => $data['address_line1'] ?? '',
                'pincode' => $data['pincode'] ?? '',
            ]);
            if ($dupes) {
                $duplicates[] = ['row' => $rowNum, 'data' => $data, 'matches' => $dupes];
            }
            $valid[] = ['row' => $rowNum, 'data' => $data];
        }
        fclose($fh);

        $importId = db()->prepare(
            'INSERT INTO import_history (filename, original_filename, total_rows, success_rows, failed_rows, status, imported_by, started_at)
             VALUES (:f,:o,:t,0,:fail,:status,:u,NOW())'
        );
        $importId->execute([
            'f' => $storedName,
            'o' => $original,
            't' => count($valid) + count($invalid),
            'fail' => count($invalid),
            'status' => 'validated',
            'u' => Auth::instance()->id(),
        ]);
        $id = (int) db()->lastInsertId();

        $_SESSION['import_preview'] = [
            'import_id' => $id,
            'file' => $storedName,
            'valid' => $valid,
            'invalid' => $invalid,
            'duplicates' => $duplicates,
        ];

        if ($invalid) {
            $failPath = STORAGE_PATH . '/imports/failed_' . $id . '.csv';
            $ff = fopen($failPath, 'w');
            fputcsv($ff, ['row', 'errors', 'company_name', 'primary_mobile']);
            foreach ($invalid as $inv) {
                fputcsv($ff, [$inv['row'], implode('; ', $inv['errors']), $inv['data']['company_name'] ?? '', $inv['data']['primary_mobile'] ?? '']);
            }
            fclose($ff);
            db()->prepare('UPDATE import_history SET error_report_path=:p WHERE id=:id')
                ->execute(['p' => 'failed_' . $id . '.csv', 'id' => $id]);
        }

        flash('success', 'File validated. Review the preview and confirm import.');
        redirect('import');
    }

    public function confirm(): void
    {
        AuthMiddleware::handle('import.run');
        Csrf::requireValid();
        $preview = $_SESSION['import_preview'] ?? null;
        if (!$preview) {
            flash('error', 'No import preview available.');
            redirect('import');
        }

        $allowDuplicates = !empty($_POST['import_duplicates']);
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $lcoModel = new LcoModel();
            $success = 0;
            $statusId = (int) $pdo->query("SELECT id FROM lco_statuses WHERE slug='active' LIMIT 1")->fetchColumn();
            $uid = (int) Auth::instance()->id();

            foreach ($preview['valid'] as $item) {
                $d = $item['data'];
                $isDup = false;
                foreach ($preview['duplicates'] as $dup) {
                    if ($dup['row'] === $item['row']) {
                        $isDup = true;
                        break;
                    }
                }
                if ($isDup && !$allowDuplicates) {
                    continue;
                }

                $stateId = null;
                $districtId = null;
                $cityId = null;
                if (!empty($d['state'])) {
                    $st = $pdo->prepare('SELECT id FROM states WHERE name=:n LIMIT 1');
                    $st->execute(['n' => $d['state']]);
                    $stateId = $st->fetchColumn() ?: null;
                }
                if ($stateId && !empty($d['district'])) {
                    $dt = $pdo->prepare('SELECT id FROM districts WHERE name=:n AND state_id=:s LIMIT 1');
                    $dt->execute(['n' => $d['district'], 's' => $stateId]);
                    $districtId = $dt->fetchColumn() ?: null;
                }
                if ($districtId && !empty($d['city'])) {
                    $ct = $pdo->prepare('SELECT id FROM cities WHERE name=:n AND district_id=:d LIMIT 1');
                    $ct->execute(['n' => $d['city'], 'd' => $districtId]);
                    $cityId = $ct->fetchColumn() ?: null;
                }

                $payload = [
                    'basic' => [
                        'company_name' => $d['company_name'],
                        'legal_name' => $d['legal_name'] ?? '',
                        'owner_name' => $d['owner_name'],
                        'primary_contact_name' => $d['primary_contact_name'] ?? $d['owner_name'],
                        'contact_designation' => '',
                        'primary_mobile' => $d['primary_mobile'],
                        'alternate_mobile' => $d['alternate_mobile'] ?? '',
                        'whatsapp_number' => $d['whatsapp_number'] ?? '',
                        'landline_number' => '',
                        'email' => $d['email'] ?? '',
                        'alternate_email' => '',
                        'website' => '',
                        'preferred_communication' => 'mobile',
                        'operator_type' => $d['operator_type'] ?? 'independent_lco',
                        'mso_id' => null,
                        'isp_id' => null,
                        'mso_name_other' => '',
                        'isp_name_other' => '',
                        'status_id' => $statusId,
                        'status_reason' => 'CSV import',
                        'verification_status' => 'pending',
                        'risk_level' => 'low',
                        'priority' => 'normal',
                        'assigned_to' => $uid,
                        'remarks' => ($d['remarks'] ?? '') . ' [CSV Import]',
                    ],
                    'address' => [
                        'address_line1' => $d['address_line1'] ?? 'N/A',
                        'address_line2' => $d['address_line2'] ?? '',
                        'landmark' => '',
                        'locality' => '',
                        'village_town' => '',
                        'city_id' => $cityId,
                        'city_other' => $cityId ? '' : ($d['city'] ?? ''),
                        'block_name' => '',
                        'district_id' => $districtId,
                        'district_other' => $districtId ? '' : ($d['district'] ?? ''),
                        'state_id' => $stateId,
                        'state_other' => $stateId ? '' : ($d['state'] ?? ''),
                        'pincode' => $d['pincode'] ?? '',
                        'country' => 'India',
                        'latitude' => '',
                        'longitude' => '',
                        'maps_url' => '',
                    ],
                    'business' => [
                        'business_type_id' => null,
                        'year_started' => null,
                        'gst_registered' => !empty($d['gstin']) ? 1 : 0,
                        'gstin' => $d['gstin'] ?? '',
                        'pan' => $d['pan'] ?? '',
                        'tan' => '',
                        'udyam_number' => '',
                        'lco_registration_number' => '',
                        'postal_registration_number' => '',
                        'registration_authority' => '',
                        'registration_date' => null,
                        'registration_expiry' => null,
                        'licence_number' => '',
                        'licence_issue_date' => null,
                        'licence_expiry_date' => null,
                        'billing_name' => '',
                        'billing_address' => '',
                        'bank_account_name' => '',
                        'bank_name' => '',
                        'bank_account_number' => '',
                        'bank_ifsc' => '',
                        'bank_branch' => '',
                    ],
                    'network' => [
                        'headend_name' => '',
                        'network_type' => null,
                        'est_cable_subscribers' => 0,
                        'est_broadband_subscribers' => 0,
                        'est_total_subscribers' => (int) ($d['est_total_subscribers'] ?? 0),
                        'active_connections' => 0,
                        'inactive_connections' => 0,
                        'employee_count' => 0,
                        'field_teams' => 0,
                        'office_opening_time' => null,
                        'office_closing_time' => null,
                        'emergency_contact' => '',
                        'service_support_number' => '',
                        'billing_cycle' => '',
                        'collection_method' => '',
                        'monthly_turnover_range' => '',
                        'remarks' => '',
                    ],
                    'contacts' => [],
                    'service_areas' => [],
                    'services' => [],
                ];
                $lcoModel->createFull($payload, $uid);
                $success++;
            }

            $pdo->prepare(
                "UPDATE import_history SET success_rows=:s, status='completed', completed_at=NOW(),
                 summary=:summary WHERE id=:id"
            )->execute([
                's' => $success,
                'summary' => json_encode(['imported' => $success, 'skipped_duplicates' => !$allowDuplicates]),
                'id' => $preview['import_id'],
            ]);
            $pdo->commit();
            AuditLog::write('csv_import', 'import', (string) $preview['import_id'], null, ['imported' => $success]);
            unset($_SESSION['import_preview']);
            flash('success', "Import completed. {$success} records imported.");
        } catch (\Throwable $e) {
            $pdo->rollBack();
            db()->prepare("UPDATE import_history SET status='failed' WHERE id=:id")
                ->execute(['id' => $preview['import_id']]);
            flash('error', 'Import failed and was rolled back. ' . (config('app.debug') ? $e->getMessage() : ''));
        }
        redirect('import');
    }

    public function downloadFailed(string $id): void
    {
        AuthMiddleware::handle('import.run');
        $stmt = db()->prepare('SELECT error_report_path FROM import_history WHERE id=:id');
        $stmt->execute(['id' => (int) $id]);
        $file = $stmt->fetchColumn();
        if (!$file) {
            abort(404);
        }
        $path = STORAGE_PATH . '/imports/' . $file;
        if (!is_file($path)) {
            abort(404);
        }
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        readfile($path);
        exit;
    }
}
