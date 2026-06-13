@extends('admin.layouts.app')
@section('title', 'Trading Signals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-0">Trading Signals</h5>
        <p class="text-muted small mb-0">Create and manage trading signals</p>
    </div>
    <a href="{{ route('admin.signals.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Signal
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-4">
                <select name="market_type" class="form-select form-select-sm">
                    <option value="">All Markets</option>
                    @foreach(['crypto','forex','stocks','commodities','indices'] as $m)
                        <option value="{{ $m }}" {{ request('market_type')===$m ? 'selected':'' }}>{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['active','hit_tp1','hit_tp2','hit_tp3','hit_sl','cancelled','expired'] as $s)
                        <option value="{{ $s }}" {{ request('status')===$s ? 'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.signals.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x"></i></a>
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
                        <th>Symbol</th>
                        <th>Type</th>
                        <th>Entry</th>
                        <th>SL / TP1</th>
                        <th>R:R</th>
                        <th>Status</th>
                        <th>Premium</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($signals as $signal)
                    <tr>
                        <td>
                            <div class="fw-600">{{ $signal->symbol }}</div>
                            <div class="text-muted small">{{ ucfirst($signal->market_type) }} · {{ $signal->timeframe }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $signal->signal_type === 'buy' ? 'badge-buy' : 'badge-sell' }}">
                                <i class="bi bi-arrow-{{ $signal->signal_type === 'buy' ? 'up' : 'down' }}"></i>
                                {{ strtoupper($signal->signal_type) }}
                            </span>
                        </td>
                        <td class="small">{{ $signal->entry_price ? number_format($signal->entry_price, 4) : '—' }}</td>
                        <td class="small text-muted">
                            {{ $signal->stop_loss ? number_format($signal->stop_loss,4) : '—' }} /
                            {{ $signal->take_profit_1 ? number_format($signal->take_profit_1,4) : '—' }}
                        </td>
                        <td class="small">{{ $signal->risk_reward_ratio ? '1:'.$signal->risk_reward_ratio : '—' }}</td>
                        <td>
                            @php
                                $statusColors = ['active'=>'success','hit_tp1'=>'info','hit_tp2'=>'info','hit_tp3'=>'info',
                                                 'hit_sl'=>'danger','cancelled'=>'secondary','expired'=>'warning'];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$signal->status] ?? 'secondary' }}">
                                {{ ucwords(str_replace('_',' ',$signal->status)) }}
                            </span>
                        </td>
                        <td>
                            @if($signal->is_premium)
                                <span class="badge badge-premium"><i class="bi bi-star-fill"></i></span>
                            @else
                                <span class="text-muted small">Free</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $signal->created_at->format('M d') }}</td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('admin.signals.edit', $signal) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($signal->status === 'active')
                                <button class="btn btn-sm btn-warning" title="Close Signal"
                                        data-bs-toggle="modal" data-bs-target="#closeModal{{ $signal->id }}">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                @endif
                                <form action="{{ route('admin.signals.destroy', $signal) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this signal?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Close Signal Modal --}}
                    @if($signal->status === 'active')
                    <div class="modal fade" id="closeModal{{ $signal->id }}" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title">Close: {{ $signal->symbol }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.signals.close', $signal) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small">Result</label>
                                            <select name="status" class="form-select form-select-sm" required>
                                                <option value="hit_tp1">Hit TP1 ✅</option>
                                                <option value="hit_tp2">Hit TP2 ✅</option>
                                                <option value="hit_tp3">Hit TP3 ✅</option>
                                                <option value="hit_sl">Hit Stop Loss ❌</option>
                                                <option value="cancelled">Cancelled</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">Result %</label>
                                            <input type="number" step="0.01" name="result_percentage" class="form-control form-control-sm" placeholder="+5.2">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Close Signal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No signals found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($signals->hasPages())
    <div class="card-footer bg-white border-0">{{ $signals->links() }}</div>
    @endif
</div>
@endsection
