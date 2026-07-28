<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Handle service response.
     */
    protected function respond(
        array $response,
        int $errorStatus = 400
    ): JsonResponse {

        if (!$response['success']) {

            return JsonResponseHelper::error(
                $response['message'],
                $errorStatus
            );
        }

        return JsonResponseHelper::success(
            $response['message'],
            $response['data'] ?? null
        );
    }
}