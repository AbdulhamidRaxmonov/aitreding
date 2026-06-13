@extends('admin.layouts.app')
@section('title', 'Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-0">Users</h5>
        <p class="text-muted small mb-0">Manage registered users</p>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name or email…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active"  {{ request('status')=='active'  ? 'selected':'' }}>Active</option>
                    <option value="banned"  {{ request('status')=='banned'  ? 'selected':'' }}>Banned</option>
                    <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Pending</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="filter" class="form-select form-select-sm">
                    <option value="">All Users</option>
                    <option value="premium" {{ request('filter')=='premium' ? 'selected':'' }}>Premium Only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Analyses</th>
                        <th>Joined</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                     style="width:36px;height:36px;font-size:.85rem;font-weight:700;flex-shrink:0">
                                    {{ strtoupper(substr($user->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-600 small">{{ $user->name }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge
                                {{ $user->status === 'active' ? 'bg-success' : ($user->status === 'banned' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td>
                            @if($user->activeSubscription)
                                <span class="badge badge-premium">{{ $user->activeSubscription->plan?->name ?? 'Premium' }}</span>
                            @else
                                <span class="text-muted small">Free</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $user->chart_analyses_count ?? '—' }}</td>
                        <td class="text-muted small">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($user->status === 'banned')
                                <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <button class="btn btn-sm btn-success" title="Unban"><i class="bi bi-unlock"></i></button>
                                </form>
                                @else
                                <form action="{{ route('admin.users.ban', $user) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <button class="btn btn-sm btn-warning" title="Ban"><i class="bi bi-ban"></i></button>
                                </form>
                                @endif
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white border-0">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
