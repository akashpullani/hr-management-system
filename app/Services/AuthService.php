<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService
{
    /**
     * Employee login.
     */
    public function login(array $data): array
    {
        $employee = DB::table('employees')
            ->where('official_email', $data['official_email'])
            ->where('status', 'active')
            ->first();

        if (!$employee) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        if (!Hash::check($data['password'], $employee->password)) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        try {

            // Get Employee model instance
            $employeeModel = Employee::find($employee->id);

            // Delete old tokens
            $employeeModel->tokens()->delete();

            // Create new token
            $token = $employeeModel
                ->createToken('auth_token')//this code will fail without HasApiTokens.
                ->plainTextToken;

            return [
                'success' => true,
                'message' => 'Login successful.',
                'data' => [
                    'token' => $token,
                    'employee' => [
                        'id' => $employee->id,
                        'employee_code' => $employee->employee_code,
                        'full_name' => $employee->full_name,
                        'official_email' => $employee->official_email,
                        'role_id' => $employee->role_id
                    ]
                ]
            ];

        } catch (\Throwable $e) {

            Log::error($e->getMessage());

            return [
                'success' => false,
                'message' => 'Login failed.',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
 * Employee logout.
 */
public function logout($request): array//receives the authenticated user
{
    try {

        $request->user()->currentAccessToken()->delete();

        return [
            'success' => true,
            'message' => 'Logout successful.'
        ];

    } catch (\Throwable $e) {

        Log::error($e->getMessage());

        return [
            'success' => false,
            'message' => 'Logout failed.'
        ];
    }
}
}