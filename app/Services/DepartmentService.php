<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DepartmentService
{
    /**
     * Get all active departments.
     */
    public function getAll()
    {
        return DB::table('departments')
            ->select(
                'id',
                'department_name',
                'description',
                'status',
                'created_at',
                'updated_at'
            )
            ->where('status', 'active')
            ->orderBy('department_name')
            ->get();
    }

    /**
     * Get department by ID.
     */
    public function getById(int $id)
    {
        return DB::table('departments')
            ->where('id', $id)
            ->where('status', 'active')
            ->first();
    }

    /**
     * Create a new department.
     */
    public function create(array $data): bool
    {
        return DB::table('departments')->insert([
            'department_name' => $data['department_name'],
            'description'     => $data['description'] ?? null,
            'status'          => 'active',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    /**
     * Update an existing department.
     */
    public function update(int $id, array $data): bool//Laravel treats a non-zero result as true and zero as false.
    {
        return DB::table('departments')
            ->where('id', $id)
            ->update([
                'department_name' => $data['department_name'],
                'description'     => $data['description'] ?? null,
                'updated_at'      => now(),
            ]);
    }

    /**
     * Soft delete a department.
     */
    public function delete(int $id): bool
    {
        return DB::table('departments')
            ->where('id', $id)
            ->update([
                'status'     => 'inactive',
                'updated_at' => now(),
            ]);
    }
}