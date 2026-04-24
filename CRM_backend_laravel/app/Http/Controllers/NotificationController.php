<?php
namespace App\Http\Controllers;
use App\Models\CrmNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = CrmNotification::orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        $unreadCount = CrmNotification::whereNull('read_at')->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    public function markRead($id)
    {
        CrmNotification::findOrFail($id)->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        CrmNotification::whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}