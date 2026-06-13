<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushNotification;
use App\Models\User;
use App\Services\FirebaseNotificationService;
use Illuminate\Http\Request;

class NotificationAdminController extends Controller
{
    public function __construct(private FirebaseNotificationService $fcm) {}

    public function index()
    {
        $notifications = \DB::table('push_notifications')->latest()->paginate(20);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        $userCount = User::where('role', 'user')->whereNotNull('fcm_token')->count();
        return view('admin.notifications.create', compact('userCount'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:100',
            'body'       => 'required|string|max:500',
            'target'     => 'required|in:all,premium,free',
            'type'       => 'required|in:general,signal,promo,system',
        ]);

        $query = User::where('role', 'user')->whereNotNull('fcm_token')->where('status', 'active');

        if ($request->target === 'premium') {
            $query->whereHas('activeSubscription');
        } elseif ($request->target === 'free') {
            $query->whereDoesntHave('activeSubscription');
        }

        $tokens = $query->pluck('fcm_token')->toArray();
        $sent   = $this->fcm->sendToMultiple($tokens, $request->title, $request->body, [
            'type' => $request->type,
        ]);

        \DB::table('push_notifications')->insert([
            'title'      => $request->title,
            'body'       => $request->body,
            'type'       => $request->type,
            'is_broadcast' => true,
            'status'     => 'sent',
            'sent_count' => $sent,
            'sent_at'    => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', "Notification sent to {$sent} devices.");
    }
}
