<?php

namespace App\Http\Controllers\API;

use App\Models\TradingJournal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TradingJournalController extends BaseApiController
{
    /**
     * GET /api/journal
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->tradingJournals()->orderByDesc('opened_at');

        if ($request->market_type) {
            $query->where('market_type', $request->market_type);
        }
        if ($request->outcome) {
            $query->where('outcome', $request->outcome);
        }
        if ($request->symbol) {
            $query->where('symbol', 'like', '%' . $request->symbol . '%');
        }

        $journals = $query->paginate($request->get('per_page', 15));
        return $this->paginated($journals);
    }

    /**
     * GET /api/journal/stats
     */
    public function stats(Request $request): JsonResponse
    {
        $user   = $request->user();
        $trades = $user->tradingJournals()->where('outcome', '!=', 'open');

        $total  = $trades->count();
        $wins   = $trades->where('outcome', 'win')->count();
        $losses = $trades->where('outcome', 'loss')->count();

        $winRate      = $total > 0 ? round(($wins / $total) * 100, 2) : 0;
        $totalPnl     = $trades->sum('profit_loss');
        $avgWin       = $wins > 0
            ? $trades->where('outcome', 'win')->avg('profit_loss')
            : 0;
        $avgLoss      = $losses > 0
            ? $trades->where('outcome', 'loss')->avg('profit_loss')
            : 0;

        $byMarket = $user->tradingJournals()
            ->selectRaw('market_type, count(*) as total, sum(profit_loss) as pnl')
            ->groupBy('market_type')
            ->get();

        return $this->success([
            'total_trades'  => $total,
            'wins'          => $wins,
            'losses'        => $losses,
            'breakeven'     => $trades->where('outcome', 'breakeven')->count(),
            'open_trades'   => $user->tradingJournals()->where('outcome', 'open')->count(),
            'win_rate'      => $winRate,
            'total_pnl'     => round($totalPnl, 2),
            'avg_win'       => round($avgWin, 2),
            'avg_loss'      => round($avgLoss, 2),
            'profit_factor' => $avgLoss != 0 ? round(abs($avgWin / $avgLoss), 2) : 0,
            'by_market'     => $byMarket,
        ]);
    }

    /**
     * POST /api/journal
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'symbol'        => 'required|string|max:30',
            'market_type'   => 'required|in:crypto,forex,stocks,commodities',
            'trade_type'    => 'required|in:buy,sell',
            'entry_price'   => 'required|numeric|min:0',
            'exit_price'    => 'nullable|numeric|min:0',
            'quantity'      => 'nullable|numeric|min:0',
            'stop_loss'     => 'nullable|numeric|min:0',
            'take_profit'   => 'nullable|numeric|min:0',
            'timeframe'     => 'nullable|string|max:10',
            'notes'         => 'nullable|string|max:2000',
            'screenshot'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'emotion'       => 'nullable|in:confident,fearful,greedy,neutral,excited,anxious',
            'outcome'       => 'nullable|in:win,loss,breakeven,open',
            'strategy'      => 'nullable|in:trend_following,breakout,scalping,swing,reversal,other',
            'opened_at'     => 'nullable|date',
            'closed_at'     => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $data = $request->except('screenshot');
        $data['user_id'] = $request->user()->id;
        $data['symbol']  = strtoupper($request->symbol);

        // Calculate P&L if exit price provided
        if ($request->exit_price && $request->entry_price) {
            $qty = $request->quantity ?? 1;
            if ($request->trade_type === 'buy') {
                $data['profit_loss'] = ($request->exit_price - $request->entry_price) * $qty;
            } else {
                $data['profit_loss'] = ($request->entry_price - $request->exit_price) * $qty;
            }
            $data['profit_loss_percentage'] = round(
                (($request->exit_price - $request->entry_price) / $request->entry_price) * 100,
                2
            );
        }

        // Screenshot upload
        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('journal', 'public');
        }

        $journal = TradingJournal::create($data);
        return $this->success($journal, 'Trade logged', 201);
    }

    /**
     * GET /api/journal/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $journal = $request->user()->tradingJournals()->findOrFail($id);
        return $this->success($journal);
    }

    /**
     * PUT /api/journal/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $journal = $request->user()->tradingJournals()->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'exit_price'  => 'nullable|numeric|min:0',
            'quantity'    => 'nullable|numeric|min:0',
            'notes'       => 'nullable|string|max:2000',
            'emotion'     => 'nullable|in:confident,fearful,greedy,neutral,excited,anxious',
            'outcome'     => 'nullable|in:win,loss,breakeven,open',
            'closed_at'   => 'nullable|date',
            'screenshot'  => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $data = $request->except('screenshot');

        // Recalculate P&L if exit price updated
        if ($request->exit_price) {
            $qty = $request->quantity ?? $journal->quantity ?? 1;
            if ($journal->trade_type === 'buy') {
                $data['profit_loss'] = ($request->exit_price - $journal->entry_price) * $qty;
            } else {
                $data['profit_loss'] = ($journal->entry_price - $request->exit_price) * $qty;
            }
            $data['profit_loss_percentage'] = round(
                (($request->exit_price - $journal->entry_price) / $journal->entry_price) * 100,
                2
            );
        }

        if ($request->hasFile('screenshot')) {
            if ($journal->screenshot) Storage::disk('public')->delete($journal->screenshot);
            $data['screenshot'] = $request->file('screenshot')->store('journal', 'public');
        }

        $journal->update($data);
        return $this->success($journal->fresh(), 'Trade updated');
    }

    /**
     * DELETE /api/journal/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $journal = $request->user()->tradingJournals()->findOrFail($id);
        if ($journal->screenshot) Storage::disk('public')->delete($journal->screenshot);
        $journal->delete();
        return $this->success(null, 'Trade deleted');
    }
}
