<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RoleService
{
    /**
     * Get all active roles.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllRoles()
    {
        return DB::table('roles')
            ->where('status', 'active')
            ->select(
                'id',
                'role_name',
                'description',
                'status',
                'created_at',
                'updated_at'
            )
            ->orderBy('id')
            ->get();
    }

    /**
     * Get role by ID.
     *
     * @param int $id
     * @return object|null
     */
    public function getRoleById(int $id)
    {
        return DB::table('roles')
            ->where('id', $id)
            ->where('status', 'active')
            ->first();
    }
}