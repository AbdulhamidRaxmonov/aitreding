<?php

namespace App\Http\Controllers\API;

use App\Models\Signal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SignalController extends BaseApiController
{
    /**
     * GET /api/signals
     */
    public function index(Request $request): JsonResponse
    {
        $user  = $request->user();
        $query = Signal::with('creator:id,name')
            ->orderByDesc('created_at');

        // Filter by market type
        if ($request->market_type) {
            $query->where('market_type', $request->market_type);
        }

        // Filter by signal type
        if ($request->signal_type) {
            $query->where('signal_type', $request->signal_type);
        }

        // Filter by status
        $status = $request->get('status', 'active');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Free users: show non-premium signals only OR limit preview
        if (!$user->isPremium()) {
            // Show all signals but mask premium signal details
            $signals = $query->paginate($request->get('per_page', 20));
            $signals->getCollection()->transform(
                fn($s) => $this->signalResource($s, $user->isPremium())
            );
            return $this->paginated($signals);
        }

        $signals = $query->paginate($request->get('per_page', 20));
        $signals->getCollection()->transform(
            fn($s) => $this->signalResource($s, true)
        );

        return $this->paginated($signals);
    }

    /**
     * GET /api/signals/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $signal = Signal::with('creator:id,name')->findOrFail($id);
        $isPremium = $request->user()->isPremium();

        if ($signal->is_premium && !$isPremium) {
            return response()->json([
                'success'          => false,
                'message'          => 'This is a premium signal. Upgrade to view full details.',
                'upgrade_required' => true,
                'preview'          => $this->signalResource($signal, false),
            ], 403);
        }

        return $this->success($this->signalResource($signal, $isPremium));
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    private function signalResource(Signal $signal, bool $showFull = true): array
    {
        $base = [
            'id'          => $signal->id,
            'symbol'      => $signal->symbol,
            'market_type' => $signal->market_type,
            'signal_type' => $signal->signal_type,
            'timeframe'   => $signal->timeframe,
            'risk_level'  => $signal->risk_level,
            'status'      => $signal->status,
            'is_premium'  => $signal->is_premium,
            'is_active'   => $signal->isActive(),
            'badge_color' => $signal->signal_badge_color,
            'expires_at'  => $signal->expires_at,
            'closed_at'   => $signal->closed_at,
            'created_at'  => $signal->created_at,
        ];

        if (!$showFull && $signal->is_premium) {
            // Return blurred/limited preview for free users
            return array_merge($base, [
                'entry_price'       => null,
                'stop_loss'         => null,
                'take_profit_1'     => null,
                'take_profit_2'     => null,
                'take_profit_3'     => null,
                'risk_reward_ratio' => null,
                'analysis'          => 'Upgrade to Premium to view full signal details.',
                'chart_image_url'   => null,
                'locked'            => true,
            ]);
        }

        return array_merge($base, [
            'entry_price'        => $signal->entry_price,
            'stop_loss'          => $signal->stop_loss,
            'take_profit_1'      => $signal->take_profit_1,
            'take_profit_2'      => $signal->take_profit_2,
            'take_profit_3'      => $signal->take_profit_3,
            'risk_reward_ratio'  => $signal->risk_reward_ratio,
            'analysis'           => $signal->analysis,
            'chart_image_url'    => $signal->chart_image_url,
            'result_pips'        => $signal->result_pips,
            'result_percentage'  => $signal->result_percentage,
            'locked'             => false,
        ]);
    }
}
