<?php
declare(strict_types=1);

/**
 * Audit logging helper.
 *
 * Inserts a row into `audit_logs` if the table exists.
 * Silently swallows all errors so it never breaks a page.
 */

if (!function_exists('audit_log')) {
    /**
     * Record an auditable action.
     *
     * @param array<string,mixed> $meta   Additional context (passwords must NEVER be passed here)
     */
    function audit_log(
        string $action,
        string $recordType = '',
        string $recordId   = '',
        array  $meta       = []
    ): void {
        try {
            $userId    = (int) (auth_user()['user_id'] ?? 0);
            $userEmail = (string) (auth_user()['user_email'] ?? '');
            $ip        = client_ip();

            // Strip any password-like keys from meta as a safety net
            foreach (['password', 'pass', 'passwd', 'secret', 'token'] as $badKey) {
                unset($meta[$badKey]);
            }

            $metaJson = $meta !== [] ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null;

            db()->prepare(
                'INSERT INTO audit_logs
                    (user_id, user_email, action, record_type, record_id, meta_json, ip_address, user_agent, created_at)
                 VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, NOW())'
            )->execute([
                $userId ?: null,
                $userEmail !== '' ? $userEmail : null,
                $action,
                $recordType !== '' ? $recordType : null,
                $recordId !== '' ? $recordId : null,
                $metaJson,
                $ip,
                isset($_SERVER['HTTP_USER_AGENT']) ? substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 255) : null,
            ]);
        } catch (\Throwable) {
            // Table may not exist yet (pre-migration); silently ignore
        }
    }
}
