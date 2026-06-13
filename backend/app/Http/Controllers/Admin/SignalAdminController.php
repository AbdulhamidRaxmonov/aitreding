<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Signal;
use App\Services\FirebaseNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SignalAdminController extends Controller
{
    public function __construct(private FirebaseNotificationService $fcm) {}

    public function index(Request $request)
    {
        $query = Signal::latest();
        if ($request->market_type) $query->where('market_type', $request->market_type);
        if ($request->status)      $query->where('status', $request->status);
        $signals = $query->paginate(20)->withQueryString();
        return view('admin.signals.index', compact('signals'));
    }

    public function create()
    {
        return view('admin.signals.form', ['signal' => new Signal()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSignal($request);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('chart_image')) {
            $data['chart_image'] = $request->file('chart_image')->store('signals', 'public');
        }

        $signal = Signal::create($data);

        // Send push notification
        if ($request->send_notification) {
            $emoji = $signal->signal_type === 'buy' ? '🟢' : '🔴';
            $this->fcm->broadcast(
                "{$emoji} New Signal: {$signal->symbol}",
                strtoupper($signal->signal_type) . " | Entry: {$signal->entry_price} | RR: {$signal->risk_reward_ratio}",
                ['type' => 'signal', 'signal_id' => (string) $signal->id]
            );
        }

        return redirect()->route('admin.signals.index')->with('success', 'Signal created and published.');
    }

    public function edit(Signal $signal)
    {
        return view('admin.signals.form', compact('signal'));
    }

    public function update(Request $request, Signal $signal)
    {
        $data = $this->validateSignal($request);

        if ($request->hasFile('chart_image')) {
            if ($signal->chart_image) Storage::disk('public')->delete($signal->chart_image);
            $data['chart_image'] = $request->file('chart_image')->store('signals', 'public');
        }

        $signal->update($data);
        return redirect()->route('admin.signals.index')->with('success', 'Signal updated.');
    }

    public function destroy(Signal $signal)
    {
        if ($signal->chart_image) Storage::disk('public')->delete($signal->chart_image);
        $signal->delete();
        return redirect()->route('admin.signals.index')->with('success', 'Signal deleted.');
    }

    public function close(Request $request, Signal $signal)
    {
        $request->validate([
            'status'             => 'required|in:hit_tp1,hit_tp2,hit_tp3,hit_sl,cancelled',
            'result_pips'        => 'nullable|numeric',
            'result_percentage'  => 'nullable|numeric',
        ]);

        $signal->update([
            'status'             => $request->status,
            'result_pips'        => $request->result_pips,
            'result_percentage'  => $request->result_percentage,
            'closed_at'          => now(),
        ]);

        // Notify users
        $statusLabel = str_replace('_', ' ', strtoupper($request->status));
        $this->fcm->broadcast(
            "📊 Signal Update: {$signal->symbol}",
            "{$statusLabel} | " . ($request->result_percentage ? "{$request->result_percentage}%" : ''),
            ['type' => 'signal_update', 'signal_id' => (string) $signal->id]
        );

        return back()->with('success', 'Signal closed.');
    }

    private function validateSignal(Request $request): array
    {
        return $request->validate([
            'symbol'             => 'required|string|max:20',
            'market_type'        => 'required|in:crypto,forex,stocks,commodities,indices',
            'signal_type'        => 'required|in:buy,sell',
            'entry_price'        => 'nullable|numeric',
            'stop_loss'          => 'nullable|numeric',
            'take_profit_1'      => 'nullable|numeric',
            'take_profit_2'      => 'nullable|numeric',
            'take_profit_3'      => 'nullable|numeric',
            'timeframe'          => 'nullable|string|max:10',
            'risk_level'         => 'nullable|in:low,medium,high',
            'risk_reward_ratio'  => 'nullable|numeric',
            'analysis'           => 'nullable|string',
            'chart_image'        => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'is_premium'         => 'nullable|boolean',
            'expires_at'         => 'nullable|date',
        ]);
    }
}
