<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;

final class FollowupController
{
    public function store(): void
    {
        AuthMiddleware::handle('followup.manage');
        Csrf::requireValid();
        $lcoId = (int) input('lco_id');
        $subject = trim((string) input('subject', ''));
        $date = input('next_action_date');
        if ($lcoId <= 0 || $subject === '' || !$date) {
            flash('error', 'Subject and next action date are required.');
            redirect('lcos/view/' . $lcoId);
        }
        db()->prepare(
            'INSERT INTO lco_followups (lco_id, followup_type_id, subject, details, next_action_date, assigned_to, status, priority, created_by)
             VALUES (:lco_id, :followup_type_id, :subject, :details, :next_action_date, :assigned_to, :status, :priority, :created_by)'
        )->execute([
            'lco_id' => $lcoId,
            'followup_type_id' => input('followup_type_id') ?: null,
            'subject' => $subject,
            'details' => trim((string) input('details', '')) ?: null,
            'next_action_date' => $date,
            'assigned_to' => input('assigned_to') ?: Auth::instance()->id(),
            'status' => input('status', 'pending'),
            'priority' => input('priority', 'normal'),
            'created_by' => Auth::instance()->id(),
        ]);
        AuditLog::write('followup_create', 'followup', (string) db()->lastInsertId(), null, ['lco_id' => $lcoId]);
        flash('success', 'Follow-up created.');
        redirect('lcos/view/' . $lcoId . '#followups');
    }

    public function complete(string $id): void
    {
        AuthMiddleware::handle('followup.manage');
        Csrf::requireValid();
        $remarks = trim((string) input('completion_remarks', ''));
        $stmt = db()->prepare('SELECT lco_id FROM lco_followups WHERE id=:id');
        $stmt->execute(['id' => (int) $id]);
        $lcoId = $stmt->fetchColumn();
        db()->prepare(
            "UPDATE lco_followups SET status='completed', completed_at=NOW(), completion_remarks=:r WHERE id=:id"
        )->execute(['r' => $remarks ?: null, 'id' => (int) $id]);
        flash('success', 'Follow-up marked complete.');
        redirect('lcos/view/' . $lcoId . '#followups');
    }

    public function index(): void
    {
        AuthMiddleware::handle('followup.manage');
        // Mark overdue
        db()->exec("UPDATE lco_followups SET status='overdue' WHERE status IN ('pending','in_progress') AND next_action_date < CURDATE()");
        $rows = db()->query(
            "SELECT f.*, l.company_name, l.lco_code, u.full_name AS assigned_name
             FROM lco_followups f
             JOIN lcos l ON l.id=f.lco_id
             LEFT JOIN users u ON u.id=f.assigned_to
             WHERE l.is_deleted=0 AND f.status IN ('pending','in_progress','overdue')
             ORDER BY f.next_action_date ASC"
        )->fetchAll();
        view('followups/index', ['title' => 'Follow-ups', 'rows' => $rows]);
    }
}