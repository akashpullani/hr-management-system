<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Auth Service Instance.
     */
    protected AuthService $authService;

    /**
     * Constructor.
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Employee Login.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $response = $this->authService->login(
            $request->validated()//call service and validated data is passed to authservice.
        );

        if (!$response['success']) {

            return JsonResponseHelper::error(
                $response['message'],
                401
            );
        }

        return JsonResponseHelper::success(
            $response['message'],
            $response['data']
        );
    }


    /**
 * Employee logout.
 */
public function logout(Request $request)
{
    $response = $this->authService->logout($request);

    if (!$response['success']) {

        return JsonResponseHelper::error(
            $response['message'],
            401
        );
    }

    return JsonResponseHelper::success(
        $response['message']
    );
}
}