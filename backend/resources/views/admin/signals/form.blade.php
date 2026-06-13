@extends('admin.layouts.app')
@section('title', isset($signal->id) ? 'Edit Signal' : 'New Signal')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.signals.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-700 mb-0">{{ isset($signal->id) ? 'Edit Signal' : 'New Trading Signal' }}</h5>
        <p class="text-muted small mb-0">Publish a trading signal to users</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($signal->id) ? route('admin.signals.update', $signal) : route('admin.signals.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($signal->id)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Symbol *</label>
                            <input type="text" name="symbol" class="form-control"
                                   value="{{ old('symbol', $signal->symbol) }}"
                                   placeholder="BTC/USDT" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Market Type *</label>
                            <select name="market_type" class="form-select" required>
                                @foreach(['crypto','forex','stocks','commodities','indices'] as $m)
                                    <option value="{{ $m }}" {{ old('market_type',$signal->market_type)===$m ? 'selected':'' }}>
                                        {{ ucfirst($m) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Signal Type *</label>
                            <select name="signal_type" class="form-select" required>
                                <option value="buy"  {{ old('signal_type',$signal->signal_type)==='buy'  ? 'selected':'' }}>🟢 BUY</option>
                                <option value="sell" {{ old('signal_type',$signal->signal_type)==='sell' ? 'selected':'' }}>🔴 SELL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Timeframe</label>
                            <select name="timeframe" class="form-select">
                                @foreach(['1m','5m','15m','30m','1h','4h','1d','1w'] as $tf)
                                    <option value="{{ $tf }}" {{ old('timeframe',$signal->timeframe)===$tf ? 'selected':'' }}>{{ $tf }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Entry Price</label>
                            <input type="number" step="0.00000001" name="entry_price" class="form-control"
                                   value="{{ old('entry_price', $signal->entry_price) }}" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Stop Loss</label>
                            <input type="number" step="0.00000001" name="stop_loss" class="form-control"
                                   value="{{ old('stop_loss', $signal->stop_loss) }}" placeholder="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Risk/Reward Ratio</label>
                            <input type="number" step="0.01" name="risk_reward_ratio" class="form-control"
                                   value="{{ old('risk_reward_ratio', $signal->risk_reward_ratio) }}" placeholder="2.5">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Take Profit 1</label>
                            <input type="number" step="0.00000001" name="take_profit_1" class="form-control"
                                   value="{{ old('take_profit_1', $signal->take_profit_1) }}" placeholder="TP1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Take Profit 2</label>
                            <input type="number" step="0.00000001" name="take_profit_2" class="form-control"
                                   value="{{ old('take_profit_2', $signal->take_profit_2) }}" placeholder="TP2">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600 small">Take Profit 3</label>
                            <input type="number" step="0.00000001" name="take_profit_3" class="form-control"
                                   value="{{ old('take_profit_3', $signal->take_profit_3) }}" placeholder="TP3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Risk Level</label>
                            <select name="risk_level" class="form-select">
                                <option value="low"    {{ old('risk_level',$signal->risk_level)==='low'    ? 'selected':'' }}>🟢 Low</option>
                                <option value="medium" {{ old('risk_level',$signal->risk_level)==='medium' ? 'selected':'' }}>🟡 Medium</option>
                                <option value="high"   {{ old('risk_level',$signal->risk_level)==='high'   ? 'selected':'' }}>🔴 High</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Expires At</label>
                            <input type="datetime-local" name="expires_at" class="form-control"
                                   value="{{ old('expires_at', $signal->expires_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600 small">Analysis / Description</label>
                            <textarea name="analysis" class="form-control" rows="5"
                                      placeholder="Describe the trading setup and rationale…">{{ old('analysis', $signal->analysis) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Chart Image</label>
                            <input type="file" name="chart_image" class="form-control" accept="image/*">
                            @if($signal->chart_image)
                                <img src="{{ asset('storage/'.$signal->chart_image) }}" class="mt-2 img-thumbnail" style="max-height:100px">
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 small">Options</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="is_premium" value="1"
                                       id="isPremium" {{ old('is_premium', $signal->is_premium) ? 'checked':'' }}>
                                <label class="form-check-label small" for="isPremium">
                                    <i class="bi bi-star-fill text-warning"></i> Premium Signal
                                </label>
                            </div>
                            @if(!isset($signal->id))
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="send_notification" value="1"
                                       id="sendNotif" checked>
                                <label class="form-check-label small" for="sendNotif">
                                    <i class="bi bi-bell-fill text-primary"></i> Send Push Notification
                                </label>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($signal->id) ? 'Update Signal' : 'Publish Signal' }}
                        </button>
                        <a href="{{ route('admin.signals.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tips --}}
    <div class="col-lg-4">
        <div class="card border-0 bg-light">
            <div class="card-body">
                <h6 class="fw-700"><i class="bi bi-lightbulb text-warning me-2"></i>Signal Tips</h6>
                <ul class="small text-muted mb-0 ps-3">
                    <li class="mb-1">Always include Entry, SL, and at least TP1</li>
                    <li class="mb-1">R:R of 1:2 or higher is recommended</li>
                    <li class="mb-1">Low risk = SL within 1%, Medium = 1-3%, High = 3%+</li>
                    <li class="mb-1">Premium signals are hidden from free users</li>
                    <li>Push notification will alert all users instantly</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
