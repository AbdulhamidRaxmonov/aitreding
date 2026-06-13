@extends('admin.layouts.app')
@section('title', 'Subscription Plans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-0">Subscription Plans</h5>
        <p class="text-muted small mb-0">Manage pricing and features</p>
    </div>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Plan
    </a>
</div>

<div class="row g-3">
    @foreach($plans as $plan)
    <div class="col-md-6 col-xl-3">
        <div class="card {{ $plan->is_popular ? 'border-primary' : '' }}">
            @if($plan->is_popular)
                <div class="card-header bg-primary text-white text-center py-1 small fw-600">
                    ⭐ Most Popular
                </div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="fw-700 mb-0">{{ $plan->name }}</h5>
                        <div class="text-muted small">{{ $plan->slug }}</div>
                    </div>
                    <span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="mb-3">
                    <span class="fs-3 fw-700">${{ number_format($plan->price, 2) }}</span>
                    <span class="text-muted small">/{{ $plan->interval }}</span>
                </div>
                <ul class="list-unstyled small mb-3">
                    <li class="{{ $plan->has_advanced_analysis ? 'text-success' : 'text-muted' }}">
                        <i class="bi bi-{{ $plan->has_advanced_analysis ? 'check-circle-fill' : 'x-circle' }} me-1"></i>
                        Advanced Analysis
                    </li>
                    <li class="{{ $plan->has_signals ? 'text-success' : 'text-muted' }}">
                        <i class="bi bi-{{ $plan->has_signals ? 'check-circle-fill' : 'x-circle' }} me-1"></i>
                        Trading Signals
                    </li>
                    <li class="{{ $plan->has_priority_support ? 'text-success' : 'text-muted' }}">
                        <i class="bi bi-{{ $plan->has_priority_support ? 'check-circle-fill' : 'x-circle' }} me-1"></i>
                        Priority Support
                    </li>
                    <li class="{{ $plan->daily_analyses_limit === -1 ? 'text-success' : 'text-muted' }}">
                        <i class="bi bi-bar-chart me-1"></i>
                        {{ $plan->daily_analyses_limit === -1 ? 'Unlimited' : $plan->daily_analyses_limit }} Analyses/day
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.plans.toggle', $plan) }}" method="POST">
                        @csrf @method('PUT')
                        <button class="btn btn-sm {{ $plan->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                            <i class="bi bi-{{ $plan->is_active ? 'pause' : 'play' }}"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
