<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;
use App\Services\FileUpload;

final class DocumentController
{
    public function upload(): void
    {
        AuthMiddleware::handle('document.upload');
        Csrf::requireValid();
        $lcoId = (int) input('lco_id');
        if ($lcoId <= 0 || empty($_FILES['document_file'])) {
            flash('error', 'Document and LCO are required.');
            redirect('lcos/view/' . $lcoId);
        }
        try {
            $stored = FileUpload::store($_FILES['document_file'], 'documents');
            $stmt = db()->prepare(
                'INSERT INTO lco_documents (lco_id, category_id, document_name, document_number, issue_date, expiry_date,
                 issuing_authority, file_path, original_filename, file_type, file_size, notes, uploaded_by)
                 VALUES (:lco_id, :category_id, :document_name, :document_number, :issue_date, :expiry_date,
                 :issuing_authority, :file_path, :original_filename, :file_type, :file_size, :notes, :uploaded_by)'
            );
            $stmt->execute([
                'lco_id' => $lcoId,
                'category_id' => (int) input('category_id'),
                'document_name' => trim((string) input('document_name', 'Document')),
                'document_number' => trim((string) input('document_number', '')) ?: null,
                'issue_date' => input('issue_date') ?: null,
                'expiry_date' => input('expiry_date') ?: null,
                'issuing_authority' => trim((string) input('issuing_authority', '')) ?: null,
                'file_path' => $stored['file_path'],
                'original_filename' => $stored['original_filename'],
                'file_type' => $stored['file_type'],
                'file_size' => $stored['file_size'],
                'notes' => trim((string) input('notes', '')) ?: null,
                'uploaded_by' => Auth::instance()->id(),
            ]);
            $docId = (int) db()->lastInsertId();
            AuditLog::write('document_upload', 'document', (string) $docId, null, ['lco_id' => $lcoId]);
            flash('success', 'Document uploaded.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('lcos/view/' . $lcoId . '#documents');
    }

    public function verify(string $id): void
    {
        AuthMiddleware::handle('document.verify');
        Csrf::requireValid();
        $status = input('verification_status', 'verified');
        $reason = trim((string) input('rejection_reason', ''));
        $stmt = db()->prepare(
            'UPDATE lco_documents SET verification_status=:s, verified_by=:u, verified_at=NOW(), rejection_reason=:r WHERE id=:id'
        );
        $stmt->execute([
            's' => $status,
            'u' => Auth::instance()->id(),
            'r' => $status === 'rejected' ? $reason : null,
            'id' => (int) $id,
        ]);
        $lookup = db()->prepare('SELECT lco_id FROM lco_documents WHERE id=:id');
        $lookup->execute(['id' => (int) $id]);
        $lcoId = $lookup->fetchColumn();
        AuditLog::write('document_verification', 'document', $id, null, ['status' => $status]);
        flash('success', 'Document verification updated.');
        redirect('lcos/view/' . $lcoId . '#documents');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::handle('document.delete');
        Csrf::requireValid();
        $row = db()->prepare('SELECT * FROM lco_documents WHERE id=:id');
        $row->execute(['id' => (int) $id]);
        $doc = $row->fetch();
        if (!$doc) {
            abort(404);
        }
        db()->prepare('UPDATE lco_documents SET is_deleted=1, deleted_at=NOW(), deleted_by=:u WHERE id=:id')
            ->execute(['u' => Auth::instance()->id(), 'id' => (int) $id]);
        AuditLog::write('document_deletion', 'document', $id);
        flash('success', 'Document deleted.');
        redirect('lcos/view/' . $doc['lco_id'] . '#documents');
    }

    public function download(string $id): void
    {
        AuthMiddleware::handle('lco.view');
        $stmt = db()->prepare('SELECT d.*, dc.is_sensitive FROM lco_documents d JOIN document_categories dc ON dc.id=d.category_id WHERE d.id=:id AND d.is_deleted=0');
        $stmt->execute(['id' => (int) $id]);
        $doc = $stmt->fetch();
        if (!$doc) {
            abort(404);
        }
        if ((int) $doc['is_sensitive'] === 1 && !can('lco.sensitive')) {
            abort(403, 'Sensitive document access denied.');
        }
        $path = PUBLIC_PATH . '/uploads/' . $doc['file_path'];
        if (!is_file($path)) {
            abort(404, 'File missing.');
        }
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($doc['original_filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}