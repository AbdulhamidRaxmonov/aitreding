<?php

namespace App\Http\Controllers\API;

use App\Models\Watchlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WatchlistController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $items = $request->user()->watchlist()->orderBy('created_at', 'desc')->get();
        return $this->success($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'symbol'      => 'required|string|max:20',
            'market_type' => 'required|in:crypto,forex,stocks,commodities,indices',
            'name'        => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $exists = $request->user()->watchlist()
            ->where('symbol', strtoupper($request->symbol))
            ->where('market_type', $request->market_type)
            ->exists();

        if ($exists) {
            return $this->error('Already in watchlist', 409);
        }

        $item = $request->user()->watchlist()->create([
            'symbol'      => strtoupper($request->symbol),
            'market_type' => $request->market_type,
            'name'        => $request->name,
        ]);

        return $this->success($item, 'Added to watchlist', 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $item = $request->user()->watchlist()->findOrFail($id);
        $item->delete();
        return $this->success(null, 'Removed from watchlist');
    }
}
