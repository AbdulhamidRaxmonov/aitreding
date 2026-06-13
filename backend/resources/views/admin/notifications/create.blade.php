@extends('admin.layouts.app')
@section('title', 'Send Push Notification')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.notifications.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h5 class="fw-700 mb-0">Send Push Notification</h5>
        <p class="text-muted small mb-0">{{ number_format($userCount) }} devices available</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.notifications.send') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600 small">Title *</label>
                        <input type="text" name="title" class="form-control" maxlength="100"
                               placeholder="e.g. 🚨 New Signal Alert!" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600 small">Message Body *</label>
                        <textarea name="body" class="form-control" rows="4" maxlength="500"
                                  placeholder="Write your notification message…" required></textarea>
                        <div class="form-text">Max 500 characters</div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Target Audience *</label>
                            <select name="target" class="form-select" required>
                                <option value="all">📢 All Users ({{ $userCount }})</option>
                                <option value="premium">⭐ Premium Users Only</option>
                                <option value="free">🆓 Free Users Only</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Notification Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="general">📣 General</option>
                                <option value="signal">📊 Signal</option>
                                <option value="promo">🎁 Promotion</option>
                                <option value="system">⚙️ System</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary px-4"
                            onclick="return confirm('Send push notification to selected users?')">
                        <i class="bi bi-send me-1"></i> Send Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card bg-dark text-white">
            <div class="card-header bg-dark border-secondary">
                <h6 class="mb-0 text-muted small"><i class="bi bi-phone me-2"></i>Preview</h6>
            </div>
            <div class="card-body">
                <div class="bg-secondary bg-opacity-25 rounded-3 p-3" id="previewBox">
                    <div class="d-flex align-items-start gap-2">
                        <div class="rounded-2 bg-primary d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;flex-shrink:0">
                            <i class="bi bi-graph-up-arrow text-white"></i>
                        </div>
                        <div>
                            <div class="fw-600 small" id="previewTitle">Notification Title</div>
                            <div class="text-muted small mt-1" id="previewBody">Your notification message will appear here…</div>
                            <div class="text-muted mt-1" style="font-size:.7rem">TradeBuddy AI • now</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('[name=title]').addEventListener('input', e => {
    document.getElementById('previewTitle').textContent = e.target.value || 'Notification Title';
});
document.querySelector('[name=body]').addEventListener('input', e => {
    document.getElementById('previewBody').textContent = e.target.value || 'Your notification message will appear here…';
});
</script>
@endpush
