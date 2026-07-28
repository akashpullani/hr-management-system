<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DesignationService
{
    /**
     * Get all active designations.
     */
    public function getAll(): array
    {
        $designations = DB::table('designations')
            ->join('departments', 'designations.department_id', '=', 'departments.id')
            ->select(
                'designations.id',
                'designations.designation_name',
                'departments.department_name',
                'designations.description',
                'designations.status',
                'designations.created_at',
                'designations.updated_at'
            )
            ->where('designations.status', 'active')
            ->where('departments.status', 'active')
            ->orderBy('designations.id')
            ->get();

        return [
            'success' => true,
            'message' => 'Designations fetched successfully.',
            'data' => $designations
        ];
    }

    /**
     * Get designation by ID.
     */
    public function getById(int $id): array
    {
        $designation = DB::table('designations')
            ->join('departments', 'designations.department_id', '=', 'departments.id')
            ->select(
                'designations.id',
                'designations.department_id',
                'departments.department_name',
                'designations.designation_name',
                'designations.description',
                'designations.status',
                'designations.created_at',
                'designations.updated_at'
            )
            ->where('designations.id', $id)
            ->where('designations.status', 'active')
            ->first();

        if (!$designation) {
            return [
                'success' => false,
                'message' => 'Designation not found.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Designation fetched successfully.',
            'data' => $designation
        ];
    }

    /**
     * Create designation.
     */
    public function create(array $data): array
    {
        $exists = DB::table('designations')
            ->where('department_id', $data['department_id'])
            ->where('designation_name', $data['designation_name'])
            ->exists();

        if ($exists) {
            return [
                'success' => false,
                'message' => 'Designation already exists in this department.'
            ];
        }

        DB::table('designations')->insert([
            'department_id'     => $data['department_id'],
            'designation_name'  => $data['designation_name'],
            'description'       => $data['description'] ?? null,
            'status'            => 'active',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        return [
            'success' => true,
            'message' => 'Designation created successfully.'
        ];
    }

    /**
     * Update designation.
     */
    public function update(int $id, array $data): array
    {
        $designation = DB::table('designations')
            ->where('id', $id)
            ->first();

        if (!$designation) {
            return [
                'success' => false,
                'message' => 'Designation not found.'
            ];
        }

        $exists = DB::table('designations')
            ->where('department_id', $data['department_id'])
            ->where('designation_name', $data['designation_name'])
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return [
                'success' => false,
                'message' => 'Designation already exists in this department.'
            ];
        }

        DB::table('designations')
            ->where('id', $id)
            ->update([
                'department_id'    => $data['department_id'],
                'designation_name' => $data['designation_name'],
                'description'      => $data['description'] ?? null,
                'updated_at'       => now()
            ]);

        return [
            'success' => true,
            'message' => 'Designation updated successfully.'
        ];
    }

    /**
     * Soft delete designation.
     */
    public function delete(int $id): array
    {
        $designation = DB::table('designations')
            ->where('id', $id)
            ->first();

        if (!$designation) {
            return [
                'success' => false,
                'message' => 'Designation not found.'
            ];
        }

        DB::table('designations')
            ->where('id', $id)
            ->update([
                'status' => 'inactive',
                'updated_at' => now()
            ]);

        return [
            'success' => true,
            'message' => 'Designation deleted successfully.'
        ];
    }
}