<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function employeeDashboard(
        Request $request
    ): JsonResponse {

        $response = $this->dashboardService->employeeDashboard(
            $request->user()->id
        );

        return response()->json($response);

    }
}