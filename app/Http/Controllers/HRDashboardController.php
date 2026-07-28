<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class HRDashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {
    }

    /**
     * HR Dashboard.
     */
    public function index(): JsonResponse
    {
        return response()->json([

            'success' => true,

            'message' => 'Dashboard fetched successfully.',

            'data' => $this->dashboardService
                ->hrDashboard()

        ]);
    }
}