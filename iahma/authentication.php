<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

auth_require();

if (!in_array(auth_role(), ['1', '2', '3'], true)) {
    flash_set('danger', 'Unauthorized role. Access denied.');
    auth_logout();
}
