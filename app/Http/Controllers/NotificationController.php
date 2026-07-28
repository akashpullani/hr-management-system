<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }

    /**
     * Get logged-in employee notifications.
     */
    public function index(
        Request $request
    ): JsonResponse {

        return response()->json([

            'success' => true,

            'message' => 'Notifications fetched successfully.',

            'data' => $this->notificationService
                ->getNotifications(
                    $request->user()->id
                )

        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(
        Request $request,
        int $notificationId
    ): JsonResponse {

        $this->notificationService->markAsRead(

            $notificationId,

            $request->user()->id

        );

        return response()->json([

            'success' => true,

            'message' => 'Notification marked as read.'

        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(
        Request $request
    ): JsonResponse {

        $this->notificationService->markAllAsRead(
            $request->user()->id
        );

        return response()->json([

            'success' => true,

            'message' => 'All notifications marked as read.'

        ]);
    }

    /**
     * Delete notification.
     */
    public function destroy(
        Request $request,
        int $notificationId
    ): JsonResponse {

        $this->notificationService->deleteNotification(

            $notificationId,

            $request->user()->id

        );

        return response()->json([

            'success' => true,

            'message' => 'Notification deleted successfully.'

        ]);
    }
}