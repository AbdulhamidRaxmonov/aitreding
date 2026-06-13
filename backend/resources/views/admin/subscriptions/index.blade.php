@extends('admin.layouts.app')
@section('title', 'Subscriptions')

@section('content')
<div class="mb-4">
    <h5 class="fw-700 mb-0">Subscriptions</h5>
    <p class="text-muted small mb-0">All user subscription records</p>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search user name or email…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['active','cancelled','expired','pending','trial'] as $s)
                        <option value="{{ $s }}" {{ request('status')===$s ? 'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x"></i></a>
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
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Starts</th>
                        <th>Expires</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                    <tr>
                        <td>
                            <div class="small fw-600">{{ $sub->user?->name }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $sub->user?->email }}</div>
                        </td>
                        <td><span class="badge badge-premium">{{ $sub->plan?->name }}</span></td>
                        <td>
                            @php
                                $sc = ['active'=>'success','cancelled'=>'danger','expired'=>'secondary','pending'=>'warning','trial'=>'info'];
                            @endphp
                            <span class="badge bg-{{ $sc[$sub->status] ?? 'secondary' }}">{{ ucfirst($sub->status) }}</span>
                        </td>
                        <td class="fw-600 small">${{ number_format($sub->amount_paid,2) }}</td>
                        <td class="text-muted small">{{ $sub->starts_at?->format('M d, Y') }}</td>
                        <td class="text-muted small">{{ $sub->ends_at?->format('M d, Y') }}</td>
                        <td class="text-muted small">{{ ucfirst(str_replace('_',' ',$sub->payment_method ?? '—')) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No subscriptions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subscriptions->hasPages())
    <div class="card-footer bg-white border-0">{{ $subscriptions->links() }}</div>
    @endif
</div>
@endsection
