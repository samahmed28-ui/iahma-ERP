<?php
declare(strict_types=1);

namespace App\Models;

use App\Services\LcoCodeGenerator;
use PDO;

final class LcoModel extends BaseModel
{
    public function find(int $id, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT l.*, st.name AS status_name, st.slug AS status_slug, st.color AS status_color,
                       m.name AS mso_name, i.name AS isp_name,
                       cu.full_name AS created_by_name, uu.full_name AS updated_by_name
                FROM lcos l
                LEFT JOIN lco_statuses st ON st.id = l.status_id
                LEFT JOIN mso_companies m ON m.id = l.mso_id
                LEFT JOIN isp_companies i ON i.id = l.isp_id
                LEFT JOIN users cu ON cu.id = l.created_by
                LEFT JOIN users uu ON uu.id = l.updated_by
                WHERE l.id = :id';
        if (!$withDeleted) {
            $sql .= ' AND l.is_deleted = 0';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAddress(int $lcoId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, s.name AS state_name, d.name AS district_name, c.name AS city_name
             FROM lco_addresses a
             LEFT JOIN states s ON s.id = a.state_id
             LEFT JOIN districts d ON d.id = a.district_id
             LEFT JOIN cities c ON c.id = a.city_id
             WHERE a.lco_id = :id'
        );
        $stmt->execute(['id' => $lcoId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getBusiness(int $lcoId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, bt.name AS business_type_name
             FROM lco_business_details b
             LEFT JOIN business_types bt ON bt.id = b.business_type_id
             WHERE b.lco_id = :id'
        );
        $stmt->execute(['id' => $lcoId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getNetwork(int $lcoId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM lco_network_details WHERE lco_id = :id');
        $stmt->execute(['id' => $lcoId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getContacts(int $lcoId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM lco_contacts WHERE lco_id = :id ORDER BY is_primary DESC, name');
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getServiceAreas(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT lsa.*, sa.area_name, sa.pincode, sa.ward_number, at.name AS area_type_name,
                    s.name AS state_name, d.name AS district_name, c.name AS city_name
             FROM lco_service_areas lsa
             JOIN service_areas sa ON sa.id = lsa.service_area_id
             LEFT JOIN area_types at ON at.id = sa.area_type_id
             LEFT JOIN states s ON s.id = sa.state_id
             LEFT JOIN districts d ON d.id = sa.district_id
             LEFT JOIN cities c ON c.id = sa.city_id
             WHERE lsa.lco_id = :id
             ORDER BY lsa.is_primary DESC, sa.area_name'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getServices(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT ls.*, s.name, s.category
             FROM lco_services ls JOIN services s ON s.id = ls.service_id
             WHERE ls.lco_id = :id ORDER BY s.name'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getDocuments(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT d.*, dc.name AS category_name, dc.slug AS category_slug, dc.is_sensitive,
                    u.full_name AS uploaded_by_name
             FROM lco_documents d
             JOIN document_categories dc ON dc.id = d.category_id
             LEFT JOIN users u ON u.id = d.uploaded_by
             WHERE d.lco_id = :id AND d.is_deleted = 0
             ORDER BY d.uploaded_at DESC'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getInteractions(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, u.full_name AS created_by_name
             FROM lco_interactions i
             LEFT JOIN users u ON u.id = i.created_by
             WHERE i.lco_id = :id ORDER BY i.interaction_at DESC'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getFollowups(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT f.*, u.full_name AS assigned_name, c.full_name AS created_by_name, ft.name AS type_name
             FROM lco_followups f
             LEFT JOIN users u ON u.id = f.assigned_to
             LEFT JOIN users c ON c.id = f.created_by
             LEFT JOIN followup_types ft ON ft.id = f.followup_type_id
             WHERE f.lco_id = :id ORDER BY f.next_action_date ASC'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function getStatusHistory(int $lcoId): array
    {
        $stmt = $this->db->prepare(
            'SELECT h.*, fs.name AS from_status, ts.name AS to_status, u.full_name AS changed_by_name
             FROM lco_status_history h
             LEFT JOIN lco_statuses fs ON fs.id = h.from_status_id
             LEFT JOIN lco_statuses ts ON ts.id = h.to_status_id
             LEFT JOIN users u ON u.id = h.changed_by
             WHERE h.lco_id = :id ORDER BY h.changed_at DESC'
        );
        $stmt->execute(['id' => $lcoId]);
        return $stmt->fetchAll();
    }

    public function search(array $filters, int $page = 1, int $perPage = 25): array
    {
        $where = ['l.is_deleted = :deleted'];
        $params = ['deleted' => !empty($filters['show_deleted']) ? 1 : 0];

        $mapLike = [
            'lco_code' => 'l.lco_code',
            'company_name' => 'l.company_name',
            'mobile' => 'l.primary_mobile',
            'pincode' => 'a.pincode',
            'mso' => 'm.name',
            'isp' => 'i.name',
        ];
        foreach ($mapLike as $key => $col) {
            if (!empty($filters[$key])) {
                $where[] = "$col LIKE :$key";
                $params[$key] = '%' . $filters[$key] . '%';
            }
        }

        if (!empty($filters['state_id'])) {
            $where[] = 'a.state_id = :state_id';
            $params['state_id'] = (int) $filters['state_id'];
        }
        if (!empty($filters['district_id'])) {
            $where[] = 'a.district_id = :district_id';
            $params['district_id'] = (int) $filters['district_id'];
        }
        if (!empty($filters['city_id'])) {
            $where[] = 'a.city_id = :city_id';
            $params['city_id'] = (int) $filters['city_id'];
        }
        if (!empty($filters['status_id'])) {
            $where[] = 'l.status_id = :status_id';
            $params['status_id'] = (int) $filters['status_id'];
        }
        if (!empty($filters['verification_status'])) {
            $where[] = 'l.verification_status = :verification_status';
            $params['verification_status'] = $filters['verification_status'];
        }
        if (!empty($filters['service_area_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM lco_service_areas lsa WHERE lsa.lco_id = l.id AND lsa.service_area_id = :service_area_id)';
            $params['service_area_id'] = (int) $filters['service_area_id'];
        }
        if (!empty($filters['service_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM lco_services ls WHERE ls.lco_id = l.id AND ls.service_id = :service_id)';
            $params['service_id'] = (int) $filters['service_id'];
        }
        if (!empty($filters['created_by'])) {
            $where[] = 'l.created_by = :created_by';
            $params['created_by'] = (int) $filters['created_by'];
        }
        if (!empty($filters['created_from'])) {
            $where[] = 'DATE(l.created_at) >= :created_from';
            $params['created_from'] = $filters['created_from'];
        }
        if (!empty($filters['created_to'])) {
            $where[] = 'DATE(l.created_at) <= :created_to';
            $params['created_to'] = $filters['created_to'];
        }
        if (!empty($filters['updated_from'])) {
            $where[] = 'DATE(l.updated_at) >= :updated_from';
            $params['updated_from'] = $filters['updated_from'];
        }
        if (!empty($filters['updated_to'])) {
            $where[] = 'DATE(l.updated_at) <= :updated_to';
            $params['updated_to'] = $filters['updated_to'];
        }
        if (!empty($filters['reg_expiry_from'])) {
            $where[] = 'b.registration_expiry >= :reg_expiry_from';
            $params['reg_expiry_from'] = $filters['reg_expiry_from'];
        }
        if (!empty($filters['reg_expiry_to'])) {
            $where[] = 'b.registration_expiry <= :reg_expiry_to';
            $params['reg_expiry_to'] = $filters['reg_expiry_to'];
        }
        if (!empty($filters['licence_expiry_from'])) {
            $where[] = 'b.licence_expiry_date >= :licence_expiry_from';
            $params['licence_expiry_from'] = $filters['licence_expiry_from'];
        }
        if (!empty($filters['licence_expiry_to'])) {
            $where[] = 'b.licence_expiry_date <= :licence_expiry_to';
            $params['licence_expiry_to'] = $filters['licence_expiry_to'];
        }
        if (!empty($filters['assigned_to_me']) && !empty($filters['user_id'])) {
            $where[] = '(l.assigned_to = :uid OR l.created_by = :uid2)';
            $params['uid'] = (int) $filters['user_id'];
            $params['uid2'] = (int) $filters['user_id'];
        }
        if (!empty($filters['profile_stage']) && in_array($filters['profile_stage'], ['basic', 'detailed'], true)) {
            $where[] = 'l.profile_stage = :profile_stage';
            $params['profile_stage'] = $filters['profile_stage'];
        }

        $whereSql = implode(' AND ', $where);
        $countStmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT l.id)
             FROM lcos l
             LEFT JOIN lco_addresses a ON a.lco_id = l.id
             LEFT JOIN lco_business_details b ON b.lco_id = l.id
             LEFT JOIN mso_companies m ON m.id = l.mso_id
             LEFT JOIN isp_companies i ON i.id = l.isp_id
             WHERE $whereSql"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT l.id, l.lco_code, l.company_name, l.owner_name, l.primary_mobile, l.verification_status,
                       l.profile_stage, l.updated_at, st.name AS status_name, st.color AS status_color,
                       s.name AS state_name, d.name AS district_name, c.name AS city_name,
                       n.est_total_subscribers,
                       (SELECT sa.area_name FROM lco_service_areas lsa
                        JOIN service_areas sa ON sa.id = lsa.service_area_id
                        WHERE lsa.lco_id = l.id AND lsa.is_primary = 1 LIMIT 1) AS primary_area,
                       (SELECT GROUP_CONCAT(sv.name SEPARATOR ', ')
                        FROM lco_services ls JOIN services sv ON sv.id = ls.service_id
                        WHERE ls.lco_id = l.id) AS services_list
                FROM lcos l
                LEFT JOIN lco_addresses a ON a.lco_id = l.id
                LEFT JOIN lco_business_details b ON b.lco_id = l.id
                LEFT JOIN lco_network_details n ON n.lco_id = l.id
                LEFT JOIN lco_statuses st ON st.id = l.status_id
                LEFT JOIN states s ON s.id = a.state_id
                LEFT JOIN districts d ON d.id = a.district_id
                LEFT JOIN cities c ON c.id = a.city_id
                LEFT JOIN mso_companies m ON m.id = l.mso_id
                LEFT JOIN isp_companies i ON i.id = l.isp_id
                WHERE $whereSql
                GROUP BY l.id
                ORDER BY l.updated_at DESC, l.id DESC
                LIMIT $perPage OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'rows' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'pages' => (int) ceil(max(1, $total) / $perPage),
        ];
    }

    public function findDuplicates(array $data, ?int $excludeId = null): array
    {
        $conditions = [];
        $params = [];
        if (!empty($data['company_name'])) {
            $conditions[] = 'l.company_name = :company_name';
            $params['company_name'] = $data['company_name'];
        }
        if (!empty($data['primary_mobile'])) {
            $conditions[] = 'l.primary_mobile = :primary_mobile';
            $params['primary_mobile'] = $data['primary_mobile'];
        }
        if (!empty($data['whatsapp_number'])) {
            $conditions[] = 'l.whatsapp_number = :whatsapp_number';
            $params['whatsapp_number'] = $data['whatsapp_number'];
        }
        if (!empty($data['email'])) {
            $conditions[] = 'l.email = :email';
            $params['email'] = $data['email'];
        }
        if (!empty($data['gstin'])) {
            $conditions[] = 'b.gstin = :gstin';
            $params['gstin'] = $data['gstin'];
        }
        if (!empty($data['pan'])) {
            $conditions[] = 'b.pan = :pan';
            $params['pan'] = $data['pan'];
        }
        if (!empty($data['lco_registration_number'])) {
            $conditions[] = 'b.lco_registration_number = :lco_registration_number';
            $params['lco_registration_number'] = $data['lco_registration_number'];
        }
        if (!empty($data['address_line1']) && !empty($data['pincode'])) {
            $conditions[] = '(a.address_line1 = :address_line1 AND a.pincode = :pincode)';
            $params['address_line1'] = $data['address_line1'];
            $params['pincode'] = $data['pincode'];
        }

        if (!$conditions) {
            return [];
        }

        $sql = 'SELECT DISTINCT l.id, l.lco_code, l.company_name, l.owner_name, l.primary_mobile, l.email
                FROM lcos l
                LEFT JOIN lco_addresses a ON a.lco_id = l.id
                LEFT JOIN lco_business_details b ON b.lco_id = l.id
                WHERE l.is_deleted = 0 AND (' . implode(' OR ', $conditions) . ')';
        if ($excludeId) {
            $sql .= ' AND l.id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $sql .= ' LIMIT 20';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function createFull(array $payload, int $userId): int
    {
        $this->db->beginTransaction();
        try {
            $code = LcoCodeGenerator::next();
            $stmt = $this->db->prepare(
                'INSERT INTO lcos (
                    lco_code, company_name, legal_name, owner_name, primary_contact_name, contact_designation,
                    primary_mobile, alternate_mobile, whatsapp_number, landline_number, email, alternate_email,
                    website, preferred_communication, operator_type, mso_id, isp_id, mso_name_other, isp_name_other,
                    status_id, status_reason, status_changed_at, status_changed_by, verification_status,
                    risk_level, priority, assigned_to, remarks, profile_stage, details_completed_at,
                    created_by, updated_by
                 ) VALUES (
                    :lco_code, :company_name, :legal_name, :owner_name, :primary_contact_name, :contact_designation,
                    :primary_mobile, :alternate_mobile, :whatsapp_number, :landline_number, :email, :alternate_email,
                    :website, :preferred_communication, :operator_type, :mso_id, :isp_id, :mso_name_other, :isp_name_other,
                    :status_id, :status_reason, NOW(), :status_changed_by, :verification_status,
                    :risk_level, :priority, :assigned_to, :remarks, :profile_stage, :details_completed_at,
                    :created_by, :updated_by
                 )'
            );
            $basic = $payload['basic'];
            $stage = ($basic['profile_stage'] ?? 'detailed') === 'basic' ? 'basic' : 'detailed';
            $stmt->execute([
                'lco_code' => $code,
                'company_name' => $basic['company_name'],
                'legal_name' => $basic['legal_name'] ?: null,
                'owner_name' => $basic['owner_name'],
                'primary_contact_name' => $basic['primary_contact_name'] ?: null,
                'contact_designation' => $basic['contact_designation'] ?: null,
                'primary_mobile' => $basic['primary_mobile'],
                'alternate_mobile' => $basic['alternate_mobile'] ?: null,
                'whatsapp_number' => $basic['whatsapp_number'] ?: null,
                'landline_number' => $basic['landline_number'] ?: null,
                'email' => $basic['email'] ?: null,
                'alternate_email' => $basic['alternate_email'] ?: null,
                'website' => $basic['website'] ?: null,
                'preferred_communication' => $basic['preferred_communication'] ?: 'mobile',
                'operator_type' => $basic['operator_type'] ?: 'independent_lco',
                'mso_id' => $basic['mso_id'] ?: null,
                'isp_id' => $basic['isp_id'] ?: null,
                'mso_name_other' => $basic['mso_name_other'] ?: null,
                'isp_name_other' => $basic['isp_name_other'] ?: null,
                'status_id' => $basic['status_id'] ?: null,
                'status_reason' => $basic['status_reason'] ?: null,
                'status_changed_by' => $userId,
                'verification_status' => $basic['verification_status'] ?: 'pending',
                'risk_level' => $basic['risk_level'] ?: 'low',
                'priority' => $basic['priority'] ?: 'normal',
                'assigned_to' => $basic['assigned_to'] ?: $userId,
                'remarks' => $basic['remarks'] ?: null,
                'profile_stage' => $stage,
                'details_completed_at' => $stage === 'detailed' ? date('Y-m-d H:i:s') : null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            $lcoId = (int) $this->db->lastInsertId();

            $this->saveAddress($lcoId, $payload['address']);
            if ($stage === 'detailed' || !empty($payload['save_business'])) {
                $this->saveBusiness($lcoId, $payload['business'] ?? []);
                $this->saveNetwork($lcoId, $payload['network'] ?? []);
            } else {
                // Minimal related rows so profile pages do not break
                $this->saveBusiness($lcoId, $payload['business'] ?? [
                    'business_type_id' => null, 'year_started' => null, 'gst_registered' => 0,
                    'gstin' => '', 'pan' => '', 'tan' => '', 'udyam_number' => '',
                    'lco_registration_number' => '', 'postal_registration_number' => '',
                    'registration_authority' => '', 'registration_date' => null, 'registration_expiry' => null,
                    'licence_number' => '', 'licence_issue_date' => null, 'licence_expiry_date' => null,
                    'billing_name' => '', 'billing_address' => '',
                    'bank_account_name' => '', 'bank_name' => '', 'bank_account_number' => '',
                    'bank_ifsc' => '', 'bank_branch' => '',
                ]);
                $this->saveNetwork($lcoId, $payload['network'] ?? [
                    'headend_name' => '', 'network_type' => null,
                    'est_cable_subscribers' => 0, 'est_broadband_subscribers' => 0, 'est_total_subscribers' => 0,
                    'active_connections' => 0, 'inactive_connections' => 0, 'employee_count' => 0, 'field_teams' => 0,
                    'office_opening_time' => null, 'office_closing_time' => null,
                    'emergency_contact' => '', 'service_support_number' => '',
                    'billing_cycle' => '', 'collection_method' => '', 'monthly_turnover_range' => '', 'remarks' => '',
                ]);
            }
            $this->syncContacts($lcoId, $payload['contacts'] ?? []);
            $this->syncServiceAreas($lcoId, $payload['service_areas'] ?? []);
            $this->syncServices($lcoId, $payload['services'] ?? []);

            if (!empty($basic['status_id'])) {
                $this->db->prepare(
                    'INSERT INTO lco_status_history (lco_id, from_status_id, to_status_id, reason, changed_by)
                     VALUES (:lid, NULL, :to, :reason, :by)'
                )->execute([
                    'lid' => $lcoId,
                    'to' => $basic['status_id'],
                    'reason' => $basic['status_reason'] ?: 'Initial status',
                    'by' => $userId,
                ]);
            }

            $this->db->commit();
            return $lcoId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updateFull(int $lcoId, array $payload, int $userId): void
    {
        $existing = $this->find($lcoId);
        if (!$existing) {
            throw new \RuntimeException('LCO not found');
        }

        $this->db->beginTransaction();
        try {
            $basic = $payload['basic'];
            $markDetailed = ($payload['basic']['profile_stage'] ?? 'detailed') !== 'basic';
            $stmt = $this->db->prepare(
                'UPDATE lcos SET
                    company_name=:company_name, legal_name=:legal_name, owner_name=:owner_name,
                    primary_contact_name=:primary_contact_name, contact_designation=:contact_designation,
                    primary_mobile=:primary_mobile, alternate_mobile=:alternate_mobile, whatsapp_number=:whatsapp_number,
                    landline_number=:landline_number, email=:email, alternate_email=:alternate_email, website=:website,
                    preferred_communication=:preferred_communication, operator_type=:operator_type,
                    mso_id=:mso_id, isp_id=:isp_id, mso_name_other=:mso_name_other, isp_name_other=:isp_name_other,
                    profile_stage=:profile_stage,
                    details_completed_at=CASE
                        WHEN :mark_detailed = 1 AND (details_completed_at IS NULL OR profile_stage = \'basic\') THEN NOW()
                        ELSE details_completed_at
                    END,
                    verification_status=:verification_status, risk_level=:risk_level, priority=:priority,
                    assigned_to=:assigned_to, remarks=:remarks, updated_by=:updated_by
                 WHERE id = :id'
            );
            $stmt->execute([
                'company_name' => $basic['company_name'],
                'legal_name' => $basic['legal_name'] ?: null,
                'owner_name' => $basic['owner_name'],
                'primary_contact_name' => $basic['primary_contact_name'] ?: null,
                'contact_designation' => $basic['contact_designation'] ?: null,
                'primary_mobile' => $basic['primary_mobile'],
                'alternate_mobile' => $basic['alternate_mobile'] ?: null,
                'whatsapp_number' => $basic['whatsapp_number'] ?: null,
                'landline_number' => $basic['landline_number'] ?: null,
                'email' => $basic['email'] ?: null,
                'alternate_email' => $basic['alternate_email'] ?: null,
                'website' => $basic['website'] ?: null,
                'preferred_communication' => $basic['preferred_communication'] ?: 'mobile',
                'operator_type' => $basic['operator_type'] ?: 'independent_lco',
                'mso_id' => $basic['mso_id'] ?: null,
                'isp_id' => $basic['isp_id'] ?: null,
                'mso_name_other' => $basic['mso_name_other'] ?: null,
                'isp_name_other' => $basic['isp_name_other'] ?: null,
                'profile_stage' => $markDetailed ? 'detailed' : 'basic',
                'mark_detailed' => $markDetailed ? 1 : 0,
                'verification_status' => $basic['verification_status'] ?: 'pending',
                'risk_level' => $basic['risk_level'] ?: 'low',
                'priority' => $basic['priority'] ?: 'normal',
                'assigned_to' => $basic['assigned_to'] ?: null,
                'remarks' => $basic['remarks'] ?: null,
                'updated_by' => $userId,
                'id' => $lcoId,
            ]);

            if (!empty($basic['status_id']) && (int) $basic['status_id'] !== (int) $existing['status_id']) {
                $this->changeStatus($lcoId, (int) $basic['status_id'], $basic['status_reason'] ?? '', $userId);
            }

            $this->saveAddress($lcoId, $payload['address']);
            $this->saveBusiness($lcoId, $payload['business']);
            $this->saveNetwork($lcoId, $payload['network']);
            $this->syncContacts($lcoId, $payload['contacts'] ?? []);
            $this->syncServiceAreas($lcoId, $payload['service_areas'] ?? []);
            $this->syncServices($lcoId, $payload['services'] ?? []);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function changeStatus(int $lcoId, int $toStatusId, string $reason, int $userId): void
    {
        $current = $this->find($lcoId);
        if (!$current) {
            throw new \RuntimeException('LCO not found');
        }
        $from = $current['status_id'] ? (int) $current['status_id'] : null;
        $this->db->prepare(
            'UPDATE lcos SET status_id=:sid, status_reason=:reason, status_changed_at=NOW(), status_changed_by=:by, updated_by=:by2 WHERE id=:id'
        )->execute([
            'sid' => $toStatusId,
            'reason' => $reason ?: null,
            'by' => $userId,
            'by2' => $userId,
            'id' => $lcoId,
        ]);
        $this->db->prepare(
            'INSERT INTO lco_status_history (lco_id, from_status_id, to_status_id, reason, changed_by)
             VALUES (:lid, :from, :to, :reason, :by)'
        )->execute([
            'lid' => $lcoId,
            'from' => $from,
            'to' => $toStatusId,
            'reason' => $reason ?: null,
            'by' => $userId,
        ]);
    }

    public function softDelete(int $id, int $userId): void
    {
        $this->db->prepare(
            'UPDATE lcos SET is_deleted=1, deleted_at=NOW(), deleted_by=:by, updated_by=:by2 WHERE id=:id'
        )->execute(['by' => $userId, 'by2' => $userId, 'id' => $id]);
    }

    public function restore(int $id, int $userId): void
    {
        $this->db->prepare(
            'UPDATE lcos SET is_deleted=0, deleted_at=NULL, deleted_by=NULL, updated_by=:by WHERE id=:id'
        )->execute(['by' => $userId, 'id' => $id]);
    }

    public function purge(int $id): void
    {
        $this->db->prepare('DELETE FROM lcos WHERE id = :id')->execute(['id' => $id]);
    }

    public function adjacentIds(int $id): array
    {
        $prev = $this->db->prepare('SELECT id FROM lcos WHERE is_deleted=0 AND id < :id ORDER BY id DESC LIMIT 1');
        $prev->execute(['id' => $id]);
        $next = $this->db->prepare('SELECT id FROM lcos WHERE is_deleted=0 AND id > :id ORDER BY id ASC LIMIT 1');
        $next->execute(['id' => $id]);
        return [
            'prev' => $prev->fetchColumn() ?: null,
            'next' => $next->fetchColumn() ?: null,
        ];
    }

    private function saveAddress(int $lcoId, array $a): void
    {
        $exists = $this->db->prepare('SELECT id FROM lco_addresses WHERE lco_id = :id');
        $exists->execute(['id' => $lcoId]);
        $params = [
            'lco_id' => $lcoId,
            'address_line1' => $a['address_line1'] ?? '',
            'address_line2' => $a['address_line2'] ?: null,
            'landmark' => $a['landmark'] ?: null,
            'locality' => $a['locality'] ?: null,
            'village_town' => $a['village_town'] ?: null,
            'city_id' => $a['city_id'] ?: null,
            'city_other' => $a['city_other'] ?: null,
            'block_name' => $a['block_name'] ?: null,
            'district_id' => $a['district_id'] ?: null,
            'district_other' => $a['district_other'] ?: null,
            'state_id' => $a['state_id'] ?: null,
            'state_other' => $a['state_other'] ?: null,
            'pincode' => $a['pincode'] ?: null,
            'country' => $a['country'] ?: 'India',
            'latitude' => $a['latitude'] !== '' ? $a['latitude'] : null,
            'longitude' => $a['longitude'] !== '' ? $a['longitude'] : null,
            'maps_url' => $a['maps_url'] ?: null,
        ];
        if ($exists->fetchColumn()) {
            $this->db->prepare(
                'UPDATE lco_addresses SET address_line1=:address_line1, address_line2=:address_line2, landmark=:landmark,
                 locality=:locality, village_town=:village_town, city_id=:city_id, city_other=:city_other,
                 block_name=:block_name, district_id=:district_id, district_other=:district_other,
                 state_id=:state_id, state_other=:state_other, pincode=:pincode, country=:country,
                 latitude=:latitude, longitude=:longitude, maps_url=:maps_url WHERE lco_id=:lco_id'
            )->execute($params);
        } else {
            $this->db->prepare(
                'INSERT INTO lco_addresses (lco_id, address_line1, address_line2, landmark, locality, village_town,
                 city_id, city_other, block_name, district_id, district_other, state_id, state_other, pincode,
                 country, latitude, longitude, maps_url)
                 VALUES (:lco_id, :address_line1, :address_line2, :landmark, :locality, :village_town,
                 :city_id, :city_other, :block_name, :district_id, :district_other, :state_id, :state_other, :pincode,
                 :country, :latitude, :longitude, :maps_url)'
            )->execute($params);
        }
    }

    private function saveBusiness(int $lcoId, array $b): void
    {
        $exists = $this->db->prepare('SELECT id FROM lco_business_details WHERE lco_id = :id');
        $exists->execute(['id' => $lcoId]);
        $params = [
            'lco_id' => $lcoId,
            'business_type_id' => $b['business_type_id'] ?: null,
            'year_started' => $b['year_started'] ?: null,
            'gst_registered' => !empty($b['gst_registered']) ? 1 : 0,
            'gstin' => $b['gstin'] ? strtoupper($b['gstin']) : null,
            'pan' => $b['pan'] ? strtoupper($b['pan']) : null,
            'tan' => $b['tan'] ? strtoupper($b['tan']) : null,
            'udyam_number' => $b['udyam_number'] ?: null,
            'lco_registration_number' => $b['lco_registration_number'] ?: null,
            'postal_registration_number' => $b['postal_registration_number'] ?: null,
            'registration_authority' => $b['registration_authority'] ?: null,
            'registration_date' => $b['registration_date'] ?: null,
            'registration_expiry' => $b['registration_expiry'] ?: null,
            'licence_number' => $b['licence_number'] ?: null,
            'licence_issue_date' => $b['licence_issue_date'] ?: null,
            'licence_expiry_date' => $b['licence_expiry_date'] ?: null,
            'billing_name' => $b['billing_name'] ?: null,
            'billing_address' => $b['billing_address'] ?: null,
            'bank_account_name' => $b['bank_account_name'] ?: null,
            'bank_name' => $b['bank_name'] ?: null,
            'bank_account_number' => $b['bank_account_number'] ?: null,
            'bank_ifsc' => $b['bank_ifsc'] ?: null,
            'bank_branch' => $b['bank_branch'] ?: null,
        ];
        if ($exists->fetchColumn()) {
            $this->db->prepare(
                'UPDATE lco_business_details SET business_type_id=:business_type_id, year_started=:year_started,
                 gst_registered=:gst_registered, gstin=:gstin, pan=:pan, tan=:tan, udyam_number=:udyam_number,
                 lco_registration_number=:lco_registration_number, postal_registration_number=:postal_registration_number,
                 registration_authority=:registration_authority, registration_date=:registration_date,
                 registration_expiry=:registration_expiry, licence_number=:licence_number,
                 licence_issue_date=:licence_issue_date, licence_expiry_date=:licence_expiry_date,
                 billing_name=:billing_name, billing_address=:billing_address,
                 bank_account_name=:bank_account_name, bank_name=:bank_name, bank_account_number=:bank_account_number,
                 bank_ifsc=:bank_ifsc, bank_branch=:bank_branch WHERE lco_id=:lco_id'
            )->execute($params);
        } else {
            $this->db->prepare(
                'INSERT INTO lco_business_details (
                    lco_id, business_type_id, year_started, gst_registered, gstin, pan, tan, udyam_number,
                    lco_registration_number, postal_registration_number, registration_authority, registration_date,
                    registration_expiry, licence_number, licence_issue_date, licence_expiry_date, billing_name,
                    billing_address, bank_account_name, bank_name, bank_account_number, bank_ifsc, bank_branch
                 ) VALUES (
                    :lco_id, :business_type_id, :year_started, :gst_registered, :gstin, :pan, :tan, :udyam_number,
                    :lco_registration_number, :postal_registration_number, :registration_authority, :registration_date,
                    :registration_expiry, :licence_number, :licence_issue_date, :licence_expiry_date, :billing_name,
                    :billing_address, :bank_account_name, :bank_name, :bank_account_number, :bank_ifsc, :bank_branch
                 )'
            )->execute($params);
        }
    }

    private function saveNetwork(int $lcoId, array $n): void
    {
        $exists = $this->db->prepare('SELECT id FROM lco_network_details WHERE lco_id = :id');
        $exists->execute(['id' => $lcoId]);
        $params = [
            'lco_id' => $lcoId,
            'headend_name' => $n['headend_name'] ?: null,
            'network_type' => $n['network_type'] ?: null,
            'est_cable_subscribers' => (int) ($n['est_cable_subscribers'] ?? 0),
            'est_broadband_subscribers' => (int) ($n['est_broadband_subscribers'] ?? 0),
            'est_total_subscribers' => (int) ($n['est_total_subscribers'] ?? 0),
            'active_connections' => (int) ($n['active_connections'] ?? 0),
            'inactive_connections' => (int) ($n['inactive_connections'] ?? 0),
            'employee_count' => (int) ($n['employee_count'] ?? 0),
            'field_teams' => (int) ($n['field_teams'] ?? 0),
            'office_opening_time' => $n['office_opening_time'] ?: null,
            'office_closing_time' => $n['office_closing_time'] ?: null,
            'emergency_contact' => $n['emergency_contact'] ?: null,
            'service_support_number' => $n['service_support_number'] ?: null,
            'billing_cycle' => $n['billing_cycle'] ?: null,
            'collection_method' => $n['collection_method'] ?: null,
            'monthly_turnover_range' => $n['monthly_turnover_range'] ?: null,
            'remarks' => $n['remarks'] ?: null,
        ];
        if ($exists->fetchColumn()) {
            $this->db->prepare(
                'UPDATE lco_network_details SET headend_name=:headend_name, network_type=:network_type,
                 est_cable_subscribers=:est_cable_subscribers, est_broadband_subscribers=:est_broadband_subscribers,
                 est_total_subscribers=:est_total_subscribers, active_connections=:active_connections,
                 inactive_connections=:inactive_connections, employee_count=:employee_count, field_teams=:field_teams,
                 office_opening_time=:office_opening_time, office_closing_time=:office_closing_time,
                 emergency_contact=:emergency_contact, service_support_number=:service_support_number,
                 billing_cycle=:billing_cycle, collection_method=:collection_method,
                 monthly_turnover_range=:monthly_turnover_range, remarks=:remarks WHERE lco_id=:lco_id'
            )->execute($params);
        } else {
            $this->db->prepare(
                'INSERT INTO lco_network_details (
                    lco_id, headend_name, network_type, est_cable_subscribers, est_broadband_subscribers,
                    est_total_subscribers, active_connections, inactive_connections, employee_count, field_teams,
                    office_opening_time, office_closing_time, emergency_contact, service_support_number,
                    billing_cycle, collection_method, monthly_turnover_range, remarks
                 ) VALUES (
                    :lco_id, :headend_name, :network_type, :est_cable_subscribers, :est_broadband_subscribers,
                    :est_total_subscribers, :active_connections, :inactive_connections, :employee_count, :field_teams,
                    :office_opening_time, :office_closing_time, :emergency_contact, :service_support_number,
                    :billing_cycle, :collection_method, :monthly_turnover_range, :remarks
                 )'
            )->execute($params);
        }
    }

    private function syncContacts(int $lcoId, array $contacts): void
    {
        $this->db->prepare('DELETE FROM lco_contacts WHERE lco_id = :id')->execute(['id' => $lcoId]);
        $primarySeen = false;
        $ins = $this->db->prepare(
            'INSERT INTO lco_contacts (lco_id, name, designation, department, primary_mobile, alternate_mobile,
             whatsapp_number, email, address, contact_type, is_primary, is_active, notes)
             VALUES (:lco_id, :name, :designation, :department, :primary_mobile, :alternate_mobile,
             :whatsapp_number, :email, :address, :contact_type, :is_primary, :is_active, :notes)'
        );
        foreach ($contacts as $c) {
            if (empty($c['name']) || empty($c['primary_mobile'])) {
                continue;
            }
            $isPrimary = !$primarySeen && !empty($c['is_primary']);
            if ($isPrimary) {
                $primarySeen = true;
            }
            $ins->execute([
                'lco_id' => $lcoId,
                'name' => $c['name'],
                'designation' => $c['designation'] ?? null,
                'department' => $c['department'] ?? null,
                'primary_mobile' => $c['primary_mobile'],
                'alternate_mobile' => $c['alternate_mobile'] ?? null,
                'whatsapp_number' => $c['whatsapp_number'] ?? null,
                'email' => $c['email'] ?? null,
                'address' => $c['address'] ?? null,
                'contact_type' => $c['contact_type'] ?? 'other',
                'is_primary' => $isPrimary ? 1 : 0,
                'is_active' => isset($c['is_active']) ? (int) $c['is_active'] : 1,
                'notes' => $c['notes'] ?? null,
            ]);
        }
    }

    private function syncServiceAreas(int $lcoId, array $areas): void
    {
        $this->db->prepare('DELETE FROM lco_service_areas WHERE lco_id = :id')->execute(['id' => $lcoId]);
        $ins = $this->db->prepare(
            'INSERT INTO lco_service_areas (lco_id, service_area_id, is_primary, service_start_date, approx_subscribers, is_active, notes)
             VALUES (:lco_id, :service_area_id, :is_primary, :service_start_date, :approx_subscribers, :is_active, :notes)'
        );
        $seen = [];
        $primarySet = false;
        foreach ($areas as $a) {
            $areaId = (int) ($a['service_area_id'] ?? 0);
            if ($areaId <= 0 || isset($seen[$areaId])) {
                continue;
            }
            $seen[$areaId] = true;
            $isPrimary = !$primarySet && !empty($a['is_primary']);
            if ($isPrimary) {
                $primarySet = true;
            }
            $ins->execute([
                'lco_id' => $lcoId,
                'service_area_id' => $areaId,
                'is_primary' => $isPrimary ? 1 : 0,
                'service_start_date' => $a['service_start_date'] ?: null,
                'approx_subscribers' => (int) ($a['approx_subscribers'] ?? 0),
                'is_active' => isset($a['is_active']) ? (int) $a['is_active'] : 1,
                'notes' => $a['notes'] ?? null,
            ]);
            $lsaId = (int) $this->db->lastInsertId();
            if (!empty($a['services']) && is_array($a['services'])) {
                $as = $this->db->prepare(
                    'INSERT INTO lco_area_services (lco_service_area_id, service_id) VALUES (:lsa, :sid)'
                );
                foreach ($a['services'] as $sid) {
                    $as->execute(['lsa' => $lsaId, 'sid' => (int) $sid]);
                }
            }
        }
    }

    private function syncServices(int $lcoId, array $serviceIds): void
    {
        $this->db->prepare('DELETE FROM lco_services WHERE lco_id = :id')->execute(['id' => $lcoId]);
        $ins = $this->db->prepare('INSERT INTO lco_services (lco_id, service_id) VALUES (:lco_id, :service_id)');
        foreach (array_unique(array_map('intval', $serviceIds)) as $sid) {
            if ($sid > 0) {
                $ins->execute(['lco_id' => $lcoId, 'service_id' => $sid]);
            }
        }
    }
}
