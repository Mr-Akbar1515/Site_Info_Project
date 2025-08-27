<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get the user's notifications.
     */
    public function index()
    {
        $user = Auth::user();

        // We can also add read notifications if we want a "view all" page later
        $notifications = $user->notifications()->latest()->limit(10)->get();

        return response()->json($notifications);
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        if ($notification) {
            $notification->markAsRead();
        }

        return response()->noContent();
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->noContent();
    }
}
