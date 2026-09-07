<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->orderBy('created_at', 'desc')->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function getUnreadNotifications()
    {
        $notifications = Auth::user()->unreadNotifications;
        $html = '';
        foreach ($notifications as $notification) {
            $url = $notification->id ? route('makeAsReadOne', $notification->id) : '#';
            $title = $notification->data['title'] ?? 'Notification';
            $time = $notification->created_at->diffForHumans();

            $html .= '
            <a class="d-flex p-3 border-bottom" href="' . $url . '">
                <div class="notifyimg bg-pink">
                    <i class="la la-file-alt text-white"></i>
                </div>
                <div class="mr-3">
                    <h5 class="notification-label mb-1">' . $title . '</h5>
                    <div class="notification-subtext">' . $time . '</div>
                </div>
                <div class="mr-auto">
                    <i class="las la-angle-left text-left text-muted"></i>
                </div>
            </a>';
        }

        return response()->json([
            'count' => $notifications->count(),
            'html' => $html,
        ]);
    }
}

