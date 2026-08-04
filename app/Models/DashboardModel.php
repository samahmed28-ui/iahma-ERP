<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class DashboardModel extends BaseModel
{
    public function stats(): array
    {
        $total = (int) $this->db->query('SELECT COUNT(*) FROM lcos WHERE is_deleted=0')->fetchColumn();
        $bySlug = $this->db->query(
            "SELECT st.slug, COUNT(*) AS cnt
             FROM lcos l JOIN lco_statuses st ON st.id = l.status_id
             WHERE l.is_deleted=0 GROUP BY st.slug"
        )->fetchAll(PDO::FETCH_KEY_PAIR);

        $cities = (int) $this->db->query(
            'SELECT COUNT(DISTINCT COALESCE(city_id, city_other)) FROM lco_addresses a
             JOIN lcos l ON l.id=a.lco_id WHERE l.is_deleted=0'
        )->fetchColumn();
        $districts = (int) $this->db->query(
            'SELECT COUNT(DISTINCT COALESCE(district_id, district_other)) FROM lco_addresses a
             JOIN lcos l ON l.id=a.lco_id WHERE l.is_deleted=0'
        )->fetchColumn();
        $areas = (int) $this->db->query('SELECT COUNT(*) FROM service_areas WHERE is_deleted=0')->fetchColumn();
        $thisMonth = (int) $this->db->query(
            "SELECT COUNT(*) FROM lcos WHERE is_deleted=0 AND YEAR(created_at)=YEAR(CURDATE()) AND MONTH(created_at)=MONTH(CURDATE())"
        )->fetchColumn();

        $expiring = (int) $this->db->query(
            "SELECT COUNT(DISTINCT d.lco_id) FROM lco_documents d
             JOIN lcos l ON l.id=d.lco_id
             WHERE l.is_deleted=0 AND d.is_deleted=0 AND d.expiry_date IS NOT NULL
               AND d.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)"
        )->fetchColumn();

        $missingDocs = (int) $this->db->query(
            "SELECT COUNT(*) FROM lcos l
             WHERE l.is_deleted=0 AND NOT EXISTS (
                SELECT 1 FROM lco_documents d WHERE d.lco_id=l.id AND d.is_deleted=0
             )"
        )->fetchColumn();

        return [
            'total' => $total,
            'active' => (int) ($bySlug['active'] ?? 0),
            'inactive' => (int) ($bySlug['temporarily_inactive'] ?? 0),
            'suspended' => (int) ($bySlug['suspended'] ?? 0),
            'pending_verification' => (int) ($bySlug['verification_pending'] ?? 0),
            'cities' => $cities,
            'districts' => $districts,
            'service_areas' => $areas,
            'added_this_month' => $thisMonth,
            'expiring_documents' => $expiring,
            'missing_documents' => $missingDocs,
        ];
    }

    public function recentLcos(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.id, l.lco_code, l.company_name, l.primary_mobile, l.created_at, st.name AS status_name, st.color
             FROM lcos l LEFT JOIN lco_statuses st ON st.id=l.status_id
             WHERE l.is_deleted=0 ORDER BY l.created_at DESC LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function recentlyUpdated(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.id, l.lco_code, l.company_name, l.updated_at, st.name AS status_name, st.color
             FROM lcos l LEFT JOIN lco_statuses st ON st.id=l.status_id
             WHERE l.is_deleted=0 ORDER BY l.updated_at DESC LIMIT :lim'
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function upcomingFollowups(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, l.company_name, l.lco_code, u.full_name AS assigned_name
             FROM lco_followups f
             JOIN lcos l ON l.id=f.lco_id
             LEFT JOIN users u ON u.id=f.assigned_to
             WHERE l.is_deleted=0 AND f.status IN ('pending','in_progress','overdue')
             ORDER BY f.next_action_date ASC LIMIT :lim"
        );
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function chartByState(): array
    {
        return $this->db->query(
            "SELECT COALESCE(s.name, a.state_other, 'Unknown') AS label, COUNT(*) AS value
             FROM lcos l
             LEFT JOIN lco_addresses a ON a.lco_id=l.id
             LEFT JOIN states s ON s.id=a.state_id
             WHERE l.is_deleted=0
             GROUP BY label ORDER BY value DESC LIMIT 15"
        )->fetchAll();
    }

    public function chartByDistrict(): array
    {
        return $this->db->query(
            "SELECT COALESCE(d.name, a.district_other, 'Unknown') AS label, COUNT(*) AS value
             FROM lcos l
             LEFT JOIN lco_addresses a ON a.lco_id=l.id
             LEFT JOIN districts d ON d.id=a.district_id
             WHERE l.is_deleted=0
             GROUP BY label ORDER BY value DESC LIMIT 15"
        )->fetchAll();
    }

    public function chartByCity(): array
    {
        return $this->db->query(
            "SELECT COALESCE(c.name, a.city_other, 'Unknown') AS label, COUNT(*) AS value
             FROM lcos l
             LEFT JOIN lco_addresses a ON a.lco_id=l.id
             LEFT JOIN cities c ON c.id=a.city_id
             WHERE l.is_deleted=0
             GROUP BY label ORDER BY value DESC LIMIT 15"
        )->fetchAll();
    }

    public function chartActiveInactive(): array
    {
        return $this->db->query(
            "SELECT CASE WHEN st.slug='active' THEN 'Active' WHEN st.slug IN ('temporarily_inactive','suspended','closed','blacklisted') THEN 'Inactive/Other' ELSE 'Other' END AS label,
                    COUNT(*) AS value
             FROM lcos l LEFT JOIN lco_statuses st ON st.id=l.status_id
             WHERE l.is_deleted=0 GROUP BY label"
        )->fetchAll();
    }

    public function chartByService(): array
    {
        return $this->db->query(
            "SELECT s.name AS label, COUNT(DISTINCT ls.lco_id) AS value
             FROM services s
             LEFT JOIN lco_services ls ON ls.service_id=s.id
             LEFT JOIN lcos l ON l.id=ls.lco_id AND l.is_deleted=0
             WHERE s.is_active=1
             GROUP BY s.id ORDER BY value DESC"
        )->fetchAll();
    }

    public function chartMonthlyTrend(): array
    {
        return $this->db->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS label, COUNT(*) AS value
             FROM lcos WHERE is_deleted=0 AND created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
             GROUP BY label ORDER BY label"
        )->fetchAll();
    }

    public function expiringDocuments(): array
    {
        return $this->db->query(
            "SELECT d.*, l.company_name, l.lco_code, dc.name AS category_name,
                    DATEDIFF(d.expiry_date, CURDATE()) AS days_left
             FROM lco_documents d
             JOIN lcos l ON l.id=d.lco_id
             JOIN document_categories dc ON dc.id=d.category_id
             WHERE l.is_deleted=0 AND d.is_deleted=0 AND d.expiry_date IS NOT NULL
               AND d.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)
             ORDER BY d.expiry_date ASC LIMIT 20"
        )->fetchAll();
    }
}
