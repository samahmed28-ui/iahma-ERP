<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\MasterModel;
use App\Services\AuditLog;
use App\Services\Auth;

final class ReportController
{
    public function index(): void
    {
        AuthMiddleware::handle('report.view');
        view('reports/index', [
            'title' => 'Reports',
            'reports' => $this->reportList(),
        ]);
    }

    public function run(string $type): void
    {
        AuthMiddleware::handle('report.view');
        $reports = $this->reportList();
        if (!isset($reports[$type])) {
            abort(404);
        }
        $filters = [
            'state_id' => input('state_id'),
            'district_id' => input('district_id'),
            'from' => input('from'),
            'to' => input('to'),
            'status_id' => input('status_id'),
            'pincode' => preg_replace('/\D+/', '', (string) input('pincode', '')),
            'service_area_id' => input('service_area_id'),
        ];
        if ($filters['pincode'] !== '' && !preg_match('/^[1-9][0-9]{5}$/', $filters['pincode'])) {
            flash('error', 'Please select or enter a valid 6-digit PIN code.');
            $filters['pincode'] = '';
        }
        $rows = $this->fetch($type, $filters);
        $format = input('format', 'html');

        if ($format === 'csv' || $format === 'excel') {
            AuthMiddleware::handle('export.run');
            if (Auth::instance()->roleSlug() === 'viewer' && !(int) setting('viewer_can_export', 0)) {
                abort(403, 'Export not permitted for viewer role.');
            }
            $this->exportCsv($type, $rows, $format === 'excel');
        }
        if ($format === 'print') {
            view('reports/print', [
                'title' => $reports[$type],
                'type' => $type,
                'rows' => $rows,
                'filters' => $filters,
            ], 'layouts/print');
            return;
        }

        // JSON endpoint for live report filtering
        if (input('format') === 'json') {
            json_response([
                'ok' => true,
                'type' => $type,
                'title' => $reports[$type],
                'count' => count($rows),
                'rows' => $rows,
                'filters' => $filters,
            ]);
        }

        $masters = new MasterModel();
        $pinForAreas = $filters['pincode'] !== '' ? $filters['pincode'] : null;
        view('reports/show', [
            'title' => $reports[$type],
            'type' => $type,
            'rows' => $rows,
            'filters' => $filters,
            'states' => $masters->states(),
            'statuses' => $masters->statuses(),
            'pincodes' => $this->availablePincodes(),
            'serviceAreas' => $masters->serviceAreas('', $pinForAreas),
            'reports' => $reports,
        ]);
    }

    private function reportList(): array
    {
        return [
            'directory' => 'Complete LCO Directory',
            'active' => 'Active LCO Report',
            'inactive' => 'Inactive and Suspended LCO Report',
            'by_state' => 'LCOs by State',
            'by_district' => 'LCOs by District',
            'by_city' => 'LCOs by City',
            'by_pincode' => 'LCOs by PIN Code (with Service Area)',
            'by_service_area' => 'LCOs by Service Area',
            'by_service' => 'LCOs by Service Offered',
            'by_mso' => 'LCOs by Associated MSO',
            'by_isp' => 'LCOs by Associated ISP',
            'subscribers' => 'LCO Subscriber Summary',
            'reg_expiry' => 'Registration Expiry Report',
            'licence_expiry' => 'Licence Expiry Report',
            'missing_docs' => 'Missing Document Report',
            'pending_verification' => 'Pending Verification Report',
            'followup_due' => 'Follow-up Due Report',
            'followup_overdue' => 'Overdue Follow-up Report',
            'newly_added' => 'Newly Added LCOs',
        ];
    }

    private function fetch(string $type, array $f): array
    {
        $base = "FROM lcos l
                 LEFT JOIN lco_addresses a ON a.lco_id=l.id
                 LEFT JOIN lco_statuses st ON st.id=l.status_id
                 LEFT JOIN states s ON s.id=a.state_id
                 LEFT JOIN districts d ON d.id=a.district_id
                 LEFT JOIN cities c ON c.id=a.city_id
                 LEFT JOIN lco_network_details n ON n.lco_id=l.id
                 LEFT JOIN lco_business_details b ON b.lco_id=l.id
                 LEFT JOIN mso_companies m ON m.id=l.mso_id
                 LEFT JOIN isp_companies i ON i.id=l.isp_id
                 WHERE l.is_deleted=0";
        $params = [];
        if (!empty($f['state_id'])) {
            $base .= ' AND a.state_id=:state_id';
            $params['state_id'] = (int) $f['state_id'];
        }
        if (!empty($f['district_id'])) {
            $base .= ' AND a.district_id=:district_id';
            $params['district_id'] = (int) $f['district_id'];
        }
        if (!empty($f['status_id'])) {
            $base .= ' AND l.status_id=:status_id';
            $params['status_id'] = (int) $f['status_id'];
        }
        if (!empty($f['from'])) {
            $base .= ' AND DATE(l.created_at)>=:from';
            $params['from'] = $f['from'];
        }
        if (!empty($f['to'])) {
            $base .= ' AND DATE(l.created_at)<=:to';
            $params['to'] = $f['to'];
        }
        if (!empty($f['pincode'])) {
            $base .= ' AND a.pincode = :pincode';
            $params['pincode'] = $f['pincode'];
        }
        if (!empty($f['service_area_id'])) {
            $base .= ' AND EXISTS (
                SELECT 1 FROM lco_service_areas lsa_f
                WHERE lsa_f.lco_id = l.id AND lsa_f.service_area_id = :service_area_id
            )';
            $params['service_area_id'] = (int) $f['service_area_id'];
        }

        $serviceAreaSelect = "(SELECT GROUP_CONCAT(DISTINCT sa.area_name ORDER BY sa.area_name SEPARATOR ', ')
             FROM lco_service_areas lsa
             JOIN service_areas sa ON sa.id = lsa.service_area_id AND sa.is_deleted = 0
             WHERE lsa.lco_id = l.id) AS service_areas";
        $primaryAreaSelect = "(SELECT sa.area_name
             FROM lco_service_areas lsa
             JOIN service_areas sa ON sa.id = lsa.service_area_id AND sa.is_deleted = 0
             WHERE lsa.lco_id = l.id
             ORDER BY lsa.is_primary DESC, sa.area_name ASC
             LIMIT 1) AS primary_service_area";
        $orderByPinThenArea = 'ORDER BY a.pincode ASC, primary_service_area ASC, service_areas ASC, l.company_name ASC';

        // PIN-code report: list LCOs (optionally filtered by PIN), sorted by service area
        if ($type === 'by_pincode') {
            $sql = "SELECT l.lco_code, l.company_name, l.owner_name, l.primary_mobile,
                           s.name AS state, d.name AS district, c.name AS city, a.pincode,
                           {$primaryAreaSelect}, {$serviceAreaSelect},
                           st.name AS status
                    {$base}
                    {$orderByPinThenArea}";
            $stmt = db()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'by_service_area') {
            return $this->fetchServiceAreaReport($f);
        }

        $sql = match ($type) {
            'directory', 'newly_added' => "SELECT l.lco_code,l.company_name,l.owner_name,l.primary_mobile,l.email,s.name AS state,d.name AS district,c.name AS city,a.pincode,{$primaryAreaSelect},{$serviceAreaSelect},st.name AS status,l.created_at $base " . (!empty($f['pincode']) ? $orderByPinThenArea : 'ORDER BY l.company_name'),
            'active' => "SELECT l.lco_code,l.company_name,l.primary_mobile,s.name AS state,d.name AS district,a.pincode,{$primaryAreaSelect},{$serviceAreaSelect},st.name AS status $base AND st.slug='active' " . (!empty($f['pincode']) ? $orderByPinThenArea : 'ORDER BY l.company_name'),
            'inactive' => "SELECT l.lco_code,l.company_name,l.primary_mobile,a.pincode,{$primaryAreaSelect},{$serviceAreaSelect},st.name AS status,l.status_reason $base AND st.slug IN ('temporarily_inactive','suspended','closed','blacklisted') ORDER BY st.name,l.company_name",
            'by_state' => "SELECT COALESCE(s.name,a.state_other,'Unknown') AS state, COUNT(*) AS total $base GROUP BY state ORDER BY total DESC",
            'by_district' => "SELECT COALESCE(d.name,a.district_other,'Unknown') AS district, COALESCE(s.name,a.state_other,'') AS state, COUNT(*) AS total $base GROUP BY district, state ORDER BY total DESC",
            'by_city' => "SELECT COALESCE(c.name,a.city_other,'Unknown') AS city, COALESCE(d.name,'') AS district, COUNT(*) AS total $base GROUP BY city, district ORDER BY total DESC",
            'by_service' => "SELECT sv.name AS service, COUNT(DISTINCT ls.lco_id) AS total FROM services sv LEFT JOIN lco_services ls ON ls.service_id=sv.id LEFT JOIN lcos l ON l.id=ls.lco_id AND l.is_deleted=0 GROUP BY sv.id ORDER BY total DESC",
            'by_mso' => "SELECT COALESCE(m.name,l.mso_name_other,'Unassigned') AS mso, COUNT(*) AS total $base GROUP BY mso ORDER BY total DESC",
            'by_isp' => "SELECT COALESCE(i.name,l.isp_name_other,'Unassigned') AS isp, COUNT(*) AS total $base GROUP BY isp ORDER BY total DESC",
            'subscribers' => "SELECT l.lco_code,l.company_name,a.pincode,{$primaryAreaSelect},n.est_cable_subscribers,n.est_broadband_subscribers,n.est_total_subscribers,n.active_connections,n.inactive_connections $base " . (!empty($f['pincode']) ? $orderByPinThenArea : 'ORDER BY n.est_total_subscribers DESC'),
            'reg_expiry' => "SELECT l.lco_code,l.company_name,a.pincode,b.lco_registration_number,b.registration_expiry,b.registration_authority $base AND b.registration_expiry IS NOT NULL ORDER BY b.registration_expiry",
            'licence_expiry' => "SELECT l.lco_code,l.company_name,a.pincode,b.licence_number,b.licence_expiry_date $base AND b.licence_expiry_date IS NOT NULL ORDER BY b.licence_expiry_date",
            'missing_docs' => "SELECT l.lco_code,l.company_name,l.primary_mobile,a.pincode,st.name AS status $base AND NOT EXISTS (SELECT 1 FROM lco_documents d WHERE d.lco_id=l.id AND d.is_deleted=0) ORDER BY l.company_name",
            'pending_verification' => "SELECT l.lco_code,l.company_name,l.primary_mobile,a.pincode,l.verification_status,l.created_at $base AND l.verification_status='pending' ORDER BY l.created_at",
            'followup_due' => "SELECT f.subject,f.next_action_date,f.status,f.priority,l.lco_code,l.company_name,u.full_name AS assigned_to FROM lco_followups f JOIN lcos l ON l.id=f.lco_id LEFT JOIN users u ON u.id=f.assigned_to WHERE l.is_deleted=0 AND f.status IN ('pending','in_progress') AND f.next_action_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY f.next_action_date",
            'followup_overdue' => "SELECT f.subject,f.next_action_date,f.status,f.priority,l.lco_code,l.company_name,u.full_name AS assigned_to FROM lco_followups f JOIN lcos l ON l.id=f.lco_id LEFT JOIN users u ON u.id=f.assigned_to WHERE l.is_deleted=0 AND (f.status='overdue' OR (f.status IN ('pending','in_progress') AND f.next_action_date < CURDATE())) ORDER BY f.next_action_date",
            default => "SELECT l.lco_code,l.company_name $base LIMIT 0",
        };

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function fetchServiceAreaReport(array $f): array
    {
        if (!empty($f['pincode'])) {
            $sql = "SELECT sa.area_name AS service_area,
                           COALESCE(sa.pincode, a.pincode) AS pincode,
                           l.lco_code, l.company_name, l.owner_name, l.primary_mobile,
                           st.name AS status,
                           CASE WHEN lsa.is_primary = 1 THEN 'Yes' ELSE 'No' END AS is_primary_area
                    FROM lco_service_areas lsa
                    JOIN service_areas sa ON sa.id = lsa.service_area_id AND sa.is_deleted = 0
                    JOIN lcos l ON l.id = lsa.lco_id AND l.is_deleted = 0
                    LEFT JOIN lco_addresses a ON a.lco_id = l.id
                    LEFT JOIN lco_statuses st ON st.id = l.status_id
                    WHERE a.pincode = :pincode";
            $params = ['pincode' => $f['pincode']];
            if (!empty($f['service_area_id'])) {
                $sql .= ' AND sa.id = :service_area_id';
                $params['service_area_id'] = (int) $f['service_area_id'];
            }
            if (!empty($f['status_id'])) {
                $sql .= ' AND l.status_id = :status_id';
                $params['status_id'] = (int) $f['status_id'];
            }
            $sql .= ' ORDER BY sa.area_name ASC, l.company_name ASC';
            $stmt = db()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        return db()->query(
            "SELECT sa.area_name, sa.pincode, COUNT(DISTINCT lsa.lco_id) AS total
             FROM service_areas sa
             LEFT JOIN lco_service_areas lsa ON lsa.service_area_id = sa.id
             LEFT JOIN lcos l ON l.id = lsa.lco_id AND l.is_deleted = 0
             WHERE sa.is_deleted = 0
             GROUP BY sa.id
             ORDER BY sa.area_name ASC"
        )->fetchAll();
    }

    private function availablePincodes(): array
    {
        return db()->query(
            "SELECT pincode, COUNT(*) AS lco_count FROM (
                SELECT a.pincode FROM lco_addresses a
                JOIN lcos l ON l.id = a.lco_id AND l.is_deleted = 0
                WHERE a.pincode IS NOT NULL AND a.pincode <> ''
                UNION ALL
                SELECT p.pincode FROM pincodes p WHERE p.is_active = 1 AND p.pincode IS NOT NULL
             ) x
             GROUP BY pincode
             ORDER BY pincode ASC"
        )->fetchAll();
    }

    private function exportCsv(string $type, array $rows, bool $excel): never
    {
        $filename = 'lco_report_' . $type . '_' . date('Ymd_His') . ($excel ? '.xls' : '.csv');
        $path = STORAGE_PATH . '/exports/' . $filename;
        $fh = fopen($path, 'w');
        if ($excel) {
            fwrite($fh, "\xEF\xBB\xBF");
        }
        if ($rows) {
            fputcsv($fh, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($fh, $row);
            }
        } else {
            fputcsv($fh, ['message']);
            fputcsv($fh, ['No records']);
        }
        fclose($fh);

        db()->prepare(
            'INSERT INTO export_history (user_id, export_type, filters_used, record_count, file_path, ip_address)
             VALUES (:u,:t,:f,:c,:p,:ip)'
        )->execute([
            'u' => Auth::instance()->id(),
            't' => $type,
            'f' => json_encode($_GET),
            'c' => count($rows),
            'p' => $filename,
            'ip' => client_ip(),
        ]);
        AuditLog::write('data_export', 'export', null, null, ['type' => $type, 'count' => count($rows)]);

        header('Content-Type: ' . ($excel ? 'application/vnd.ms-excel' : 'text/csv'));
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        readfile($path);
        exit;
    }
}
