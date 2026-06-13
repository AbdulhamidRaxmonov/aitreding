@extends('admin.layouts.app')
@section('title', 'App Settings')

@section('content')
<div class="mb-4">
    <h5 class="fw-700 mb-0">App Settings</h5>
    <p class="text-muted small mb-0">Configure application-wide settings</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf @method('PUT')

    @foreach($settings as $group => $items)
    <div class="card mb-4">
        <div class="card-header bg-white border-0 pt-3">
            <h6 class="fw-700 mb-0 text-capitalize">
                <i class="bi bi-sliders me-2 text-primary"></i>{{ ucfirst($group) }} Settings
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($items as $setting)
                <div class="col-md-6">
                    <label class="form-label small fw-600">
                        {{ ucwords(str_replace('_', ' ', $setting->key)) }}
                        @if($setting->description)
                            <span class="text-muted fw-400"> — {{ $setting->description }}</span>
                        @endif
                    </label>
                    @if($setting->type === 'boolean')
                        <select name="settings[{{ $setting->key }}]" class="form-select">
                            <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    @elseif($setting->type === 'integer')
                        <input type="number" name="settings[{{ $setting->key }}]"
                               class="form-control" value="{{ $setting->value }}">
                    @else
                        <input type="text" name="settings[{{ $setting->key }}]"
                               class="form-control" value="{{ $setting->value }}">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save me-1"></i> Save Settings
        </button>
    </div>
</form>
@endsection
