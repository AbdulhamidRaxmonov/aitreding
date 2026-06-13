@extends('admin.layouts.app')
@section('title', 'Push Notifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-0">Push Notifications</h5>
        <p class="text-muted small mb-0">History of sent notifications</p>
    </div>
    <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary">
        <i class="bi bi-send me-1"></i> Send Notification
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Sent To</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notif)
                    <tr>
                        <td class="fw-600 small">{{ $notif->title }}</td>
                        <td class="small text-muted" style="max-width:200px">
                            <span class="text-truncate d-block">{{ $notif->body }}</span>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ ucfirst($notif->type) }}</span></td>
                        <td class="small">{{ number_format($notif->sent_count) }} devices</td>
                        <td>
                            <span class="badge {{ $notif->status === 'sent' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($notif->status) }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ \Carbon\Carbon::parse($notif->sent_at)->format('M d, H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No notifications sent yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($notifications->hasPages())
    <div class="card-footer bg-white border-0">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
