<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')->with('activeSubscription.plan');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->filter === 'premium') {
            $query->whereHas('activeSubscription');
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('subscriptions.plan', 'chartAnalyses');
        $stats = [
            'total_analyses'  => $user->chartAnalyses()->count(),
            'total_spent'     => $user->subscriptions()->sum('amount_paid'),
            'active_since'    => $user->created_at->diffForHumans(),
        ];
        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'status' => 'required|in:active,banned,pending',
        ]);
        $user->update($request->only('name', 'email', 'status'));
        return redirect()->route('admin.users.show', $user)->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function ban(User $user)
    {
        $user->update(['status' => 'banned']);
        return back()->with('success', "User {$user->name} has been banned.");
    }

    public function unban(User $user)
    {
        $user->update(['status' => 'active']);
        return back()->with('success', "User {$user->name} has been unbanned.");
    }
}
