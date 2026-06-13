<?php

namespace App\Http\Controllers\API;

use App\Models\ChartAnalysis;
use App\Services\AIAnalysisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ChartAnalysisController extends BaseApiController
{
    public function __construct(private AIAnalysisService $aiService)
    {
    }

    /**
     * GET /api/analyses
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->chartAnalyses()
            ->orderByDesc('created_at');

        if ($request->market_type) {
            $query->where('market_type', $request->market_type);
        }
        if ($request->signal) {
            $query->where('signal', $request->signal);
        }

        $analyses = $query->paginate($request->get('per_page', 15));

        return $this->paginated($analyses);
    }

    /**
     * POST /api/analyses
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Check analysis quota
        if (!$user->canAnalyze()) {
            return response()->json([
                'success'          => false,
                'message'          => 'Daily analysis limit reached. Upgrade to Premium for unlimited analyses.',
                'upgrade_required' => true,
                'remaining'        => 0,
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'market_type' => 'required|in:crypto,forex,stocks,commodities,indices',
            'symbol'      => 'nullable|string|max:30',
            'timeframe'   => 'nullable|string|max:10',
            'trade_type'  => 'nullable|in:spot,futures,both',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        // Store image
        $path     = $request->file('image')->store('charts', 'public');
        $filename = $request->file('image')->getClientOriginalName();

        // Create analysis record
        $analysis = ChartAnalysis::create([
            'user_id'           => $user->id,
            'image_path'        => $path,
            'original_filename' => $filename,
            'market_type'       => $request->market_type,
            'symbol'            => $request->symbol ? strtoupper($request->symbol) : null,
            'timeframe'         => $request->timeframe,
            'trade_type'        => $request->trade_type ?? 'spot',
            'is_premium_analysis' => $user->isPremium(),
            'status'            => 'pending',
        ]);

        // Increment free usage counter
        if (!$user->isPremium()) {
            $user->increment('free_analyses_used');
            if (!$user->free_analyses_reset_date || $user->free_analyses_reset_date->lt(today())) {
                $user->update([
                    'free_analyses_used'      => 1,
                    'free_analyses_reset_date' => today(),
                ]);
            }
        }

        // Run AI analysis (synchronous - use queue in production)
        $analysis = $this->aiService->analyzeChart($analysis);

        return $this->success(
            $this->analysisResource($analysis),
            'Analysis completed',
            201
        );
    }

    /**
     * GET /api/analyses/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $analysis = $request->user()->chartAnalyses()->findOrFail($id);
        return $this->success($this->analysisResource($analysis));
    }

    /**
     * DELETE /api/analyses/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $analysis = $request->user()->chartAnalyses()->findOrFail($id);
        Storage::disk('public')->delete($analysis->image_path);
        $analysis->delete();
        return $this->success(null, 'Analysis deleted');
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    private function analysisResource(ChartAnalysis $a): array
    {
        return [
            'id'                  => $a->id,
            'image_url'           => $a->image_url,
            'market_type'         => $a->market_type,
            'symbol'              => $a->symbol,
            'timeframe'           => $a->timeframe,
            'trade_type'          => $a->trade_type,
            'signal'              => $a->signal,
            'signal_label'        => $a->signal_label,
            'signal_color'        => $a->signal_color,
            'confidence_score'    => $a->confidence_score,
            'summary'             => $a->summary,
            'trend_analysis'      => $a->trend_analysis,
            'support_resistance'  => $a->support_resistance,
            'patterns_detected'   => $a->patterns_detected,
            'indicators_analysis' => $a->indicators_analysis,
            'entry_points'        => $a->entry_points,
            'exit_points'         => $a->exit_points,
            'stop_loss'           => $a->stop_loss,
            'take_profit'         => $a->take_profit,
            'risk_reward_ratio'   => $a->risk_reward_ratio,
            'recommendation'      => $a->recommendation,
            'is_premium_analysis' => $a->is_premium_analysis,
            'status'              => $a->status,
            'tokens_used'         => $a->tokens_used,
            'created_at'          => $a->created_at,
        ];
    }
}
