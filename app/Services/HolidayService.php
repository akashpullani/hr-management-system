<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class HolidayService
{
    /**
     * Get all holidays.
     */
    public function getAllHolidays(): array
    {
        $holidays = DB::table('holidays')
            ->orderBy('holiday_date')
            ->get();

        return [
            'success' => true,
            'message' => 'Holidays retrieved successfully.',
            'data' => $holidays
        ];
    }

    /**
     * Get holiday by ID.
     */
    public function getHolidayById(int $id): array
    {
        $holiday = DB::table('holidays')
            ->where('id', $id)
            ->first();

        if (!$holiday) {
            return [
                'success' => false,
                'message' => 'Holiday not found.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Holiday retrieved successfully.',
            'data' => $holiday
        ];
    }

    /**
     * Create a holiday.
     */
    public function createHoliday(array $data): array
    {
        $id = DB::table('holidays')->insertGetId([
            'holiday_name' => $data['holiday_name'],
            'holiday_date' => $data['holiday_date'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Holiday created successfully.',
            'data' => $this->getHolidayById($id)['data']
        ];
    }

    /**
     * Update a holiday.
     */
    public function updateHoliday(int $id, array $data): array
    {
        $holiday = DB::table('holidays')
            ->where('id', $id)
            ->first();

        if (!$holiday) {
            return [
                'success' => false,
                'message' => 'Holiday not found.'
            ];
        }

        DB::table('holidays')
            ->where('id', $id)
            ->update([
                'holiday_name' => $data['holiday_name'],
                'holiday_date' => $data['holiday_date'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? true,
                'updated_at' => now(),
            ]);

        return [
            'success' => true,
            'message' => 'Holiday updated successfully.',
            'data' => $this->getHolidayById($id)['data']
        ];
    }

    /**
     * Delete a holiday.
     */
    public function deleteHoliday(int $id): array
    {
        $holiday = DB::table('holidays')
            ->where('id', $id)
            ->first();

        if (!$holiday) {
            return [
                'success' => false,
                'message' => 'Holiday not found.'
            ];
        }

        DB::table('holidays')
            ->where('id', $id)
            ->delete();

        return [
            'success' => true,
            'message' => 'Holiday deleted successfully.'
        ];
    }
}