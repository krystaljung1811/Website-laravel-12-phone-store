<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShopNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->paginate(10);

        return view('frontend.notifications.index', compact('notifications'));
    }

    public function markAsRead(ShopNotification $notification)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->id !== $notification->user_id) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return redirect()->route('frontend.notifications.index')->with('success', 'Đánh dấu đã đọc!');
    }

    public function markAllAsRead()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);

        return redirect()->route('frontend.notifications.index')->with('success', 'Đánh dấu tất cả đã đọc!');
    }
}
