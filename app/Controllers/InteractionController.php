<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;

final class InteractionController
{
    public function store(): void
    {
        AuthMiddleware::handle('note.manage');
        Csrf::requireValid();
        $lcoId = (int) input('lco_id');
        $subject = trim((string) input('subject', ''));
        if ($lcoId <= 0 || $subject === '') {
            flash('error', 'Subject is required.');
            redirect('lcos/view/' . $lcoId);
        }
        db()->prepare(
            'INSERT INTO lco_interactions (lco_id, interaction_at, interaction_type, contact_person, subject, discussion_details, outcome, priority, created_by)
             VALUES (:lco_id, :interaction_at, :interaction_type, :contact_person, :subject, :discussion_details, :outcome, :priority, :created_by)'
        )->execute([
            'lco_id' => $lcoId,
            'interaction_at' => input('interaction_at') ?: now(),
            'interaction_type' => input('interaction_type', 'note'),
            'contact_person' => trim((string) input('contact_person', '')) ?: null,
            'subject' => $subject,
            'discussion_details' => trim((string) input('discussion_details', '')) ?: null,
            'outcome' => trim((string) input('outcome', '')) ?: null,
            'priority' => input('priority', 'normal'),
            'created_by' => Auth::instance()->id(),
        ]);
        AuditLog::write('note_create', 'note', (string) db()->lastInsertId(), null, ['lco_id' => $lcoId]);
        flash('success', 'Note/interaction saved.');
        redirect('lcos/view/' . $lcoId . '#notes');
    }
}