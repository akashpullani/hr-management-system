<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

    

        $employee = $request->user();

        if (!$employee) {

            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        if ((int) $employee->role_id !== (int) $role) {
                //currently loffed in employee    ,  id from Route
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You do not have permission.'
            ], 403);
        }

        return $next($request);//continue processing the request
    }
}