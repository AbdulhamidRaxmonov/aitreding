<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseNotificationService
{
    private string $serverKey;
    private string $fcmUrl = 'https://fcm.googleapis.com/fcm/send';

    public function __construct()
    {
        $this->serverKey = env('FIREBASE_SERVER_KEY', '');
    }

    public function sendToUser(User $user, string $title, string $body, array $data = []): bool
    {
        if (!$user->fcm_token) return false;
        return $this->sendToToken($user->fcm_token, $title, $body, $data);
    }

    public function sendToToken(string $token, string $title, string $body, array $data = []): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type'  => 'application/json',
            ])->post($this->fcmUrl, [
                'to'           => $token,
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                    'sound' => 'default',
                    'badge' => '1',
                ],
                'data' => $data,
                'priority' => 'high',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('FCM notification failed', ['error' => $e->getMessage(), 'token' => $token]);
            return false;
        }
    }

    public function sendToMultiple(array $tokens, string $title, string $body, array $data = []): int
    {
        if (empty($tokens)) return 0;
        $sent = 0;
        // Batch in groups of 1000 (FCM limit)
        foreach (array_chunk($tokens, 1000) as $chunk) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'key=' . $this->serverKey,
                    'Content-Type'  => 'application/json',
                ])->post($this->fcmUrl, [
                    'registration_ids' => $chunk,
                    'notification'     => [
                        'title' => $title,
                        'body'  => $body,
                        'sound' => 'default',
                    ],
                    'data'     => $data,
                    'priority' => 'high',
                ]);

                if ($response->successful()) {
                    $sent += count($chunk);
                }
            } catch (\Exception $e) {
                Log::error('FCM batch failed', ['error' => $e->getMessage()]);
            }
        }
        return $sent;
    }

    public function broadcast(string $title, string $body, array $data = []): int
    {
        $tokens = User::whereNotNull('fcm_token')
            ->where('status', 'active')
            ->pluck('fcm_token')
            ->toArray();

        return $this->sendToMultiple($tokens, $title, $body, $data);
    }
}
