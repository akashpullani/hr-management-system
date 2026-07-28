<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LeaveTypeService
{
    /**
     * Get all leave types.
     */
    public function getAllLeaveTypes(): array
    {
        $leaveTypes = DB::table('leave_types')
            ->select(
                'id',
                'leave_name',
                'yearly_limit',
                'is_paid',
                'requires_medical_certificate',
                'description',
                'status',
                'created_at',
                'updated_at'
            )
            ->orderBy('id', 'asc')
            ->get();

        return [
            'success' => true,
            'message' => 'Leave types retrieved successfully.',
            'data' => $leaveTypes,
        ];
    }

    /**
     * Get leave type by ID.
     */
    public function getLeaveTypeById(int $id): array
    {
        $leaveType = DB::table('leave_types')
            ->where('id', $id)
            ->first();

        if (!$leaveType) {
            return [
                'success' => false,
                'message' => 'Leave type not found.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Leave type retrieved successfully.',
            'data' => $leaveType,
        ];
    }

    /**
     * Create a new leave type.
     */
    public function createLeaveType(array $data): array
    {
        $id = DB::table('leave_types')->insertGetId([
            'leave_name' => $data['leave_name'],
            'yearly_limit' => $data['yearly_limit'],
            'is_paid' => $data['is_paid'],
            'requires_medical_certificate' => $data['requires_medical_certificate'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Leave type created successfully.',
            'data' => [
                'id' => $id,
            ],
        ];
    }

    /**
     * Update leave type.
     */
    public function updateLeaveType(int $id, array $data): array
    {
        $leaveType = DB::table('leave_types')
            ->where('id', $id)
            ->first();

        if (!$leaveType) {
            return [
                'success' => false,
                'message' => 'Leave type not found.',
            ];
        }

        DB::table('leave_types')
            ->where('id', $id)
            ->update([
                'leave_name' => $data['leave_name'],
                'yearly_limit' => $data['yearly_limit'],
                'is_paid' => $data['is_paid'],
                'requires_medical_certificate' => $data['requires_medical_certificate'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
                'updated_at' => now(),
            ]);

        return [
            'success' => true,
            'message' => 'Leave type updated successfully.',
        ];
    }

    /**
     * Delete leave type.
     */
    public function deleteLeaveType(int $id): array
    {
        $leaveType = DB::table('leave_types')
            ->where('id', $id)
            ->first();

        if (!$leaveType) {
            return [
                'success' => false,
                'message' => 'Leave type not found.',
            ];
        }

        DB::table('leave_types')
            ->where('id', $id)
            ->delete();

        return [
            'success' => true,
            'message' => 'Leave type deleted successfully.',
        ];
    }
}


