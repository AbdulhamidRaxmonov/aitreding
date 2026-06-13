@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label'=>'Total Users',       'value'=>number_format($stats['total_users']),        'icon'=>'bi-people',        'color'=>'#6C63FF', 'bg'=>'rgba(108,99,255,.12)'],
            ['label'=>'Premium Users',      'value'=>number_format($stats['premium_users']),      'icon'=>'bi-star',          'color'=>'#FFD740', 'bg'=>'rgba(255,215,64,.12)'],
            ['label'=>'Analyses Today',     'value'=>number_format($stats['analyses_today']),     'icon'=>'bi-bar-chart',     'color'=>'#00C853', 'bg'=>'rgba(0,200,83,.12)'],
            ['label'=>'Active Signals',     'value'=>number_format($stats['active_signals']),     'icon'=>'bi-activity',      'color'=>'#FF6D00', 'bg'=>'rgba(255,109,0,.12)'],
            ['label'=>'Total Analyses',     'value'=>number_format($stats['total_analyses']),     'icon'=>'bi-graph-up',      'color'=>'#00BCD4', 'bg'=>'rgba(0,188,212,.12)'],
            ['label'=>'Revenue (Month)',    'value'=>'$'.number_format($stats['revenue_this_month'],2), 'icon'=>'bi-cash-stack','color'=>'#4CAF50','bg'=>'rgba(76,175,80,.12)'],
            ['label'=>'New Users Today',    'value'=>number_format($stats['new_users_today']),    'icon'=>'bi-person-plus',   'color'=>'#9C27B0', 'bg'=>'rgba(156,39,176,.12)'],
            ['label'=>'Total Revenue',      'value'=>'$'.number_format($stats['total_revenue'],2),'icon'=>'bi-wallet2',       'color'=>'#FF5722', 'bg'=>'rgba(255,87,34,.12)'],
        ];
    @endphp
    @foreach($cards as $card)
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <div>
                    <div class="fw-700 fs-5">{{ $card['value'] }}</div>
                    <div class="text-muted small">{{ $card['label'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Revenue & User Growth (6 months)</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><i class="bi bi-pie-chart me-2 text-primary"></i>Analyses by Market</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="marketChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent Data --}}
<div class="row g-3">
    {{-- Recent Users --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-people me-2 text-primary"></i>Recent Users</h6>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentUsers as $user)
                    <a href="{{ route('admin.users.show', $user) }}" class="list-group-item list-group-item-action px-3 py-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                 style="width:32px;height:32px;font-size:.8rem;font-weight:700;flex-shrink:0">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-600 small text-truncate">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ $user->email }}</div>
                            </div>
                            @if($user->activeSubscription)
                                <span class="badge badge-premium ms-auto">PRO</span>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Signals --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-activity me-2 text-primary"></i>Recent Signals</h6>
                <a href="{{ route('admin.signals.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentSignals as $signal)
                    <a href="{{ route('admin.signals.show', $signal) }}" class="list-group-item list-group-item-action px-3 py-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-600 small">{{ $signal->symbol }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ ucfirst($signal->market_type) }} • {{ $signal->timeframe }}</div>
                            </div>
                            <span class="badge {{ $signal->signal_type === 'buy' ? 'badge-buy' : 'badge-sell' }}">
                                {{ strtoupper($signal->signal_type) }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Analyses --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Recent Analyses</h6>
                <a href="{{ route('admin.analyses.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentAnalyses as $analysis)
                    <a href="{{ route('admin.analyses.show', $analysis->id) }}" class="list-group-item list-group-item-action px-3 py-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-600 small">{{ $analysis->symbol ?? ucfirst($analysis->market_type) }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ $analysis->user?->name }}</div>
                            </div>
                            @if($analysis->signal)
                            <span class="badge" style="background:{{ $analysis->signal_color }}20;color:{{ $analysis->signal_color }}">
                                {{ $analysis->signal_label }}
                            </span>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const months = @json($revenueData->pluck('month'));
const revenues = @json($revenueData->pluck('revenue'));
const users = @json($revenueData->pluck('users'));

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Revenue ($)',
                data: revenues,
                backgroundColor: 'rgba(108,99,255,.7)',
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                label: 'New Users',
                data: users,
                type: 'line',
                borderColor: '#00C853',
                backgroundColor: 'rgba(0,200,83,.1)',
                tension: .4,
                fill: true,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' } },
        scales: {
            y:  { type: 'linear', position: 'left', grid: { color: 'rgba(0,0,0,.05)' } },
            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false } },
        }
    }
});

new Chart(document.getElementById('marketChart'), {
    type: 'doughnut',
    data: {
        labels: ['Crypto', 'Forex', 'Stocks', 'Commodities', 'Indices'],
        datasets: [{
            data: [45, 25, 15, 10, 5],
            backgroundColor: ['#6C63FF','#00C853','#FFD740','#FF6D00','#00BCD4'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
