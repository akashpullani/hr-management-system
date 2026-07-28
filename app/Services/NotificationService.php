<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * Create a notification.
     */
    public function create(
        int $employeeId,
        string $title,
        string $message,
        string $type,
       
    ): void {

        DB::table('notifications')->insert([

            'employee_id' => $employeeId,

            'title' => $title,

            'message' => $message,

            'type' => strtolower($type),

            'is_read' => false,

           

            'created_at' => now(),

            'updated_at' => now()

        ]);
    }

    /**
 * Get employee notifications.
 */
public function getNotifications(
    int $employeeId
): array {

    return DB::table('notifications')
        ->where('employee_id', $employeeId)
        ->orderByDesc('created_at')
        ->get()
        ->toArray();

}

/**
 * Mark notification as read.
 */
public function markAsRead(
    int $notificationId,
    int $employeeId
): int {

    return DB::table('notifications')
        ->where('id', $notificationId)
        ->where('employee_id', $employeeId)
        ->update([

            'is_read' => true,

            'updated_at' => now()

        ]);

}
/**
 * Mark all notifications as read.
 */
public function markAllAsRead(
    int $employeeId
): int {

    return DB::table('notifications')
        ->where('employee_id', $employeeId)
        ->where('is_read', false)
        ->update([

            'is_read' => true,

            'updated_at' => now()

        ]);

}
/**
 * Delete notification.
 */
public function deleteNotification(
    int $notificationId,
    int $employeeId
): int {

    return DB::table('notifications')
        ->where('id', $notificationId)
        ->where('employee_id', $employeeId)
        ->delete();

}


}