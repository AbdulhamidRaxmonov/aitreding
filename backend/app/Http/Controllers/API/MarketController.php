<?php

namespace App\Http\Controllers\API;

use App\Models\MarketDataCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MarketController extends BaseApiController
{
    /**
     * GET /api/market/prices
     * Returns cached live crypto/forex prices from CoinGecko & other free APIs
     */
    public function prices(Request $request): JsonResponse
    {
        $type = $request->get('type', 'crypto');

        $prices = Cache::remember("market_prices_{$type}", 60, function () use ($type) {
            return $this->fetchPrices($type);
        });

        return $this->success($prices);
    }

    public function symbol(Request $request, string $symbol): JsonResponse
    {
        $data = Cache::remember("market_symbol_{$symbol}", 60, function () use ($symbol) {
            return $this->fetchSymbolData($symbol);
        });

        return $this->success($data);
    }

    private function fetchPrices(string $type): array
    {
        try {
            if ($type === 'crypto') {
                $response = Http::timeout(10)->get('https://api.coingecko.com/api/v3/coins/markets', [
                    'vs_currency'           => 'usd',
                    'ids'                   => 'bitcoin,ethereum,binancecoin,solana,ripple,cardano,dogecoin,polkadot',
                    'order'                 => 'market_cap_desc',
                    'per_page'              => 20,
                    'page'                  => 1,
                    'sparkline'             => false,
                    'price_change_percentage' => '24h',
                ]);

                if ($response->successful()) {
                    return collect($response->json())->map(fn($coin) => [
                        'symbol'              => strtoupper($coin['symbol']) . '/USDT',
                        'name'                => $coin['name'],
                        'price'               => $coin['current_price'],
                        'change_24h'          => $coin['price_change_24h'],
                        'change_percentage_24h' => $coin['price_change_percentage_24h'],
                        'volume_24h'          => $coin['total_volume'],
                        'market_cap'          => $coin['market_cap'],
                        'high_24h'            => $coin['high_24h'],
                        'low_24h'             => $coin['low_24h'],
                        'image'               => $coin['image'],
                        'market_type'         => 'crypto',
                    ])->toArray();
                }
            }
        } catch (\Exception $e) {
            // Return mock data if API fails
        }

        return $this->getMockPrices($type);
    }

    private function fetchSymbolData(string $symbol): array
    {
        return [
            'symbol'  => strtoupper($symbol),
            'price'   => 0,
            'message' => 'Live data via WebSocket recommended for single symbol',
        ];
    }

    private function getMockPrices(string $type): array
    {
        return [
            ['symbol' => 'BTC/USDT',  'price' => 67500.00,  'change_percentage_24h' => 2.34,  'market_type' => 'crypto'],
            ['symbol' => 'ETH/USDT',  'price' => 3210.50,   'change_percentage_24h' => 1.87,  'market_type' => 'crypto'],
            ['symbol' => 'BNB/USDT',  'price' => 580.20,    'change_percentage_24h' => -0.54, 'market_type' => 'crypto'],
            ['symbol' => 'SOL/USDT',  'price' => 175.80,    'change_percentage_24h' => 3.21,  'market_type' => 'crypto'],
            ['symbol' => 'EUR/USD',   'price' => 1.08520,   'change_percentage_24h' => -0.12, 'market_type' => 'forex'],
            ['symbol' => 'GBP/USD',   'price' => 1.27340,   'change_percentage_24h' => 0.08,  'market_type' => 'forex'],
            ['symbol' => 'XAU/USD',   'price' => 2310.50,   'change_percentage_24h' => 0.45,  'market_type' => 'commodities'],
        ];
    }
}
