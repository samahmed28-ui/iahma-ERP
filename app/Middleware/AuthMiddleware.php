<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Services\Auth;

final class AuthMiddleware
{
    public static function handle(?string $permission = null): void
    {
        $auth = Auth::instance();
        if ($permission) {
            $auth->requirePermission($permission);
            return;
        }
        $auth->requireLogin();
    }
}
