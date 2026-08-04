<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\DashboardModel;

final class DashboardController
{
    public function index(): void
    {
        AuthMiddleware::handle('dashboard.view');
        $model = new DashboardModel();
        view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $model->stats(),
            'recent' => $model->recentLcos(),
            'updated' => $model->recentlyUpdated(),
            'followups' => $model->upcomingFollowups(),
            'expiring' => $model->expiringDocuments(),
            'charts' => [
                'by_state' => $model->chartByState(),
                'by_district' => $model->chartByDistrict(),
                'by_city' => $model->chartByCity(),
                'active_inactive' => $model->chartActiveInactive(),
                'by_service' => $model->chartByService(),
                'monthly' => $model->chartMonthlyTrend(),
            ],
        ]);
    }
}
