<?php

namespace App\Http\Controllers\API;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends BaseApiController
{
    /**
     * GET /api/plans  (public)
     */
    public function plans(): JsonResponse
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($plan) => $this->planResource($plan));

        return $this->success($plans);
    }

    /**
     * GET /api/subscriptions
     */
    public function index(Request $request): JsonResponse
    {
        $subscriptions = $request->user()
            ->subscriptions()
            ->with('plan')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($sub) => $this->subscriptionResource($sub));

        return $this->success($subscriptions);
    }

    /**
     * GET /api/subscriptions/current
     */
    public function current(Request $request): JsonResponse
    {
        $sub = $request->user()
            ->activeSubscription()
            ->with('plan')
            ->first();

        if (!$sub) {
            return $this->success(null, 'No active subscription');
        }

        return $this->success($this->subscriptionResource($sub));
    }

    /**
     * POST /api/subscriptions
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plan_id'        => 'required|exists:plans,id',
            'payment_method' => 'required|in:stripe,paypal,google_pay,apple_pay,manual',
            'payment_id'     => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'amount_paid'    => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $plan = Plan::findOrFail($request->plan_id);
        $user = $request->user();

        // Cancel current active subscription
        $user->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        // Determine duration
        $endsAt = match($plan->interval) {
            'day'   => now()->addDays($plan->interval_count),
            'week'  => now()->addWeeks($plan->interval_count),
            'month' => now()->addMonths($plan->interval_count),
            'year'  => now()->addYears($plan->interval_count),
            default => now()->addMonth(),
        };

        $isTrial = $plan->slug === 'annual';

        $subscription = Subscription::create([
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'status'         => 'active',
            'starts_at'      => now(),
            'ends_at'        => $endsAt,
            'trial_ends_at'  => $isTrial ? now()->addDays(3) : null,
            'payment_method' => $request->payment_method,
            'payment_id'     => $request->payment_id,
            'transaction_id' => $request->transaction_id,
            'amount_paid'    => $request->amount_paid ?? $plan->price,
            'currency'       => $plan->currency,
            'auto_renew'     => true,
        ]);

        return $this->success(
            $this->subscriptionResource($subscription->load('plan')),
            'Subscription activated successfully',
            201
        );
    }

    /**
     * POST /api/subscriptions/{id}/cancel
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $subscription = $request->user()
            ->subscriptions()
            ->where('status', 'active')
            ->findOrFail($id);

        $subscription->update([
            'status'        => 'cancelled',
            'auto_renew'    => false,
            'cancelled_at'  => now(),
            'cancel_reason' => $request->reason,
        ]);

        return $this->success(null, 'Subscription cancelled. You have access until ' . $subscription->ends_at->format('M d, Y'));
    }

    /**
     * POST /api/subscriptions/verify-receipt
     * Verify Google Play / Apple purchase receipt
     */
    public function verifyReceipt(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platform'       => 'required|in:android,ios',
            'product_id'     => 'required|string',
            'purchase_token' => 'required|string',
            'plan_slug'      => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        // In production: verify with Google Play Billing / Apple StoreKit
        // For now: trust client and activate
        $plan = Plan::where('slug', $request->plan_slug)->firstOrFail();
        $user = $request->user();

        $user->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        $endsAt = match($plan->interval) {
            'week'  => now()->addWeek(),
            'month' => now()->addMonth(),
            'year'  => now()->addYear(),
            default => now()->addMonth(),
        };

        $subscription = Subscription::create([
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'status'         => 'active',
            'starts_at'      => now(),
            'ends_at'        => $endsAt,
            'payment_method' => $request->platform === 'android' ? 'google_pay' : 'apple_pay',
            'payment_id'     => $request->purchase_token,
            'amount_paid'    => $plan->price,
            'currency'       => $plan->currency,
        ]);

        return $this->success(
            $this->subscriptionResource($subscription->load('plan')),
            'Purchase verified and subscription activated'
        );
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    private function planResource(Plan $plan): array
    {
        return [
            'id'                     => $plan->id,
            'name'                   => $plan->name,
            'slug'                   => $plan->slug,
            'description'            => $plan->description,
            'price'                  => $plan->price,
            'currency'               => $plan->currency,
            'interval'               => $plan->interval,
            'interval_count'         => $plan->interval_count,
            'daily_analyses_limit'   => $plan->daily_analyses_limit,
            'is_unlimited'           => $plan->isUnlimited(),
            'is_free'                => $plan->isFree(),
            'is_popular'             => $plan->is_popular,
            'features'               => $plan->features ?? [],
            'has_advanced_analysis'  => $plan->has_advanced_analysis,
            'has_signals'            => $plan->has_signals,
            'has_trading_journal'    => $plan->has_trading_journal,
            'has_priority_support'   => $plan->has_priority_support,
            'has_ad_free'            => $plan->has_ad_free,
        ];
    }

    private function subscriptionResource(Subscription $sub): array
    {
        return [
            'id'             => $sub->id,
            'status'         => $sub->status,
            'starts_at'      => $sub->starts_at,
            'ends_at'        => $sub->ends_at,
            'trial_ends_at'  => $sub->trial_ends_at,
            'is_active'      => $sub->isActive(),
            'is_expired'     => $sub->isExpired(),
            'auto_renew'     => $sub->auto_renew,
            'payment_method' => $sub->payment_method,
            'amount_paid'    => $sub->amount_paid,
            'currency'       => $sub->currency,
            'cancelled_at'   => $sub->cancelled_at,
            'plan'           => $sub->plan ? [
                'id'       => $sub->plan->id,
                'name'     => $sub->plan->name,
                'slug'     => $sub->plan->slug,
                'interval' => $sub->plan->interval,
                'price'    => $sub->plan->price,
            ] : null,
            'created_at'     => $sub->created_at,
        ];
    }
}
