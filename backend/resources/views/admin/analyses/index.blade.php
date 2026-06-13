@extends('admin.layouts.app')
@section('title', 'Chart Analyses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-0">Chart Analyses</h5>
        <p class="text-muted small mb-0">All user-submitted chart analyses</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search user…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="market_type" class="form-select form-select-sm">
                    <option value="">All Markets</option>
                    @foreach(['crypto','forex','stocks','commodities','indices'] as $m)
                        <option value="{{ $m }}" {{ request('market_type')===$m ? 'selected':'' }}>{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="signal" class="form-select form-select-sm">
                    <option value="">All Signals</option>
                    @foreach(['strong_buy','buy','neutral','sell','strong_sell'] as $s)
                        <option value="{{ $s }}" {{ request('signal')===$s ? 'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.analyses.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x"></i></a>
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
                        <th>Chart</th>
                        <th>User</th>
                        <th>Market</th>
                        <th>Signal</th>
                        <th>Confidence</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($analyses as $analysis)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/'.$analysis->image_path) }}"
                                 style="width:48px;height:36px;object-fit:cover;border-radius:.375rem">
                        </td>
                        <td>
                            <div class="small fw-600">{{ $analysis->user?->name }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $analysis->user?->email }}</div>
                        </td>
                        <td>
                            <div class="small">{{ ucfirst($analysis->market_type) }}</div>
                            @if($analysis->symbol)
                                <div class="text-muted" style="font-size:.72rem">{{ $analysis->symbol }} {{ $analysis->timeframe }}</div>
                            @endif
                        </td>
                        <td>
                            @if($analysis->signal)
                                <span class="badge" style="background:{{ $analysis->signal_color }}20;color:{{ $analysis->signal_color }}">
                                    {{ $analysis->signal_label }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @if($analysis->confidence_score)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-fill" style="height:6px;width:60px">
                                        <div class="progress-bar bg-primary" style="width:{{ $analysis->confidence_score }}%"></div>
                                    </div>
                                    <span class="small">{{ $analysis->confidence_score }}%</span>
                                </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @if($analysis->is_premium_analysis)
                                <span class="badge badge-premium small"><i class="bi bi-star-fill"></i> Premium</span>
                            @else
                                <span class="text-muted small">Free</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $analysis->status==='completed' ? 'bg-success' : ($analysis->status==='failed' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($analysis->status) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $analysis->created_at->format('M d, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.analyses.show', $analysis->id) }}" class="btn btn-sm btn-light">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.analyses.destroy', $analysis->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this analysis?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No analyses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($analyses->hasPages())
    <div class="card-footer bg-white border-0">{{ $analyses->links() }}</div>
    @endif
</div>
@endsection
