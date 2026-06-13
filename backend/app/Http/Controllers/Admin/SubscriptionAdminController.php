<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with('user:id,name,email', 'plan:id,name,slug');
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"));
        }
        $subscriptions = $query->latest()->paginate(20)->withQueryString();
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function show(int $id)
    {
        $subscription = Subscription::with('user', 'plan')->findOrFail($id);
        return view('admin.subscriptions.show', compact('subscription'));
    }
}
