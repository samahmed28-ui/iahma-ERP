<?php
declare(strict_types=1);

/**
 * Status badge helper.
 */

if (!function_exists('status_badge')) {
    /**
     * Return a Bootstrap badge <span> for a given status string.
     *
     * @param string $status  The status value (case-insensitive).
     * @return string         HTML <span> with badge classes.
     */
    function status_badge(string $status): string
    {
        $map = [
            'active'     => 'success',
            'pending'    => 'warning',
            'paid'       => 'success',
            'terminated' => 'danger',
            'expiring'   => 'warning',
            'expired'    => 'secondary',
            'renewed'    => 'info',
            'inactive'   => 'secondary',
            'unpaid'     => 'danger',
            'partial'    => 'warning',
            'received'   => 'success',
            'cancelled'  => 'danger',
        ];

        $key    = strtolower(trim($status));
        $color  = $map[$key] ?? 'secondary';

        return '<span class="badge bg-' . $color . '">' . e($status) . '</span>';
    }
}
