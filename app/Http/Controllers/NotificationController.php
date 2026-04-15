<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $notifications
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body'  => 'required|string',
        ]);

        $notification = Auth::user()->notifications()->create([
            'id'              => \Illuminate\Support\Str::uuid(),
            'type'            => 'App\Notifications\GeneralNotification',
            'notifiable_type' => get_class(Auth::user()),
            'notifiable_id'   => Auth::id(),
            'data'            => json_encode([
                'title' => $request->title,
                'body'  => $request->body,
            ]),
            'read_at'         => null,
        ]);

        return response()->json([
            'status' => 'success',
            'data'   => $notification
        ], 201);
    }

    public function markRead($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if (!$notification) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        $notification->markAsRead();

        return response()->json(['status' => 'success', 'message' => 'Marked as read']);
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['status' => 'success', 'message' => 'All marked as read']);
    }

    public function destroy($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if (!$notification) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        $notification->delete();

        return response()->json(['status' => 'success', 'message' => 'Deleted']);
    }
}
