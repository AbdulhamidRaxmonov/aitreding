<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseApiController
{
    /**
     * POST /api/auth/register
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:6|confirmed',
            'phone'       => 'nullable|string|max:20',
            'device_type' => 'nullable|in:android,ios',
            'fcm_token'   => 'nullable|string',
            'language'    => 'nullable|string|max:5',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => $request->password,
            'phone'       => $request->phone,
            'device_type' => $request->device_type,
            'fcm_token'   => $request->fcm_token,
            'language'    => $request->language ?? 'en',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user'  => $this->userResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Registration successful', 201);
    }

    /**
     * POST /api/auth/login
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'       => 'required|email',
            'password'    => 'required|string',
            'device_type' => 'nullable|in:android,ios',
            'fcm_token'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return $this->error('Invalid email or password', 401);
        }

        $user = Auth::user();

        if ($user->status === 'banned') {
            Auth::logout();
            return $this->error('Your account has been suspended. Please contact support.', 403);
        }

        // Update FCM token and device type if provided
        $user->update(array_filter([
            'fcm_token'   => $request->fcm_token,
            'device_type' => $request->device_type,
        ]));

        // Revoke old tokens for this device (optional: keep multi-device)
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user'       => $this->userResource($user),
            'token'      => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return $this->success(null, 'Logged out successfully');
    }

    /**
     * GET /api/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('activeSubscription.plan');
        return $this->success($this->userResource($user));
    }

    /**
     * PUT /api/auth/profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|string|max:100',
            'phone'    => 'sometimes|nullable|string|max:20',
            'language' => 'sometimes|string|max:5',
            'avatar'   => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $data = $request->only(['name', 'phone', 'language']);

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->update(array_filter($data, fn($v) => $v !== null));

        return $this->success($this->userResource($user->fresh()), 'Profile updated');
    }

    /**
     * PUT /api/auth/change-password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->error('Current password is incorrect', 400);
        }

        $user->update(['password' => $request->password]);

        return $this->success(null, 'Password changed successfully');
    }

    /**
     * PUT /api/auth/fcm-token
     */
    public function updateFcmToken(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'fcm_token'   => 'required|string',
            'device_type' => 'required|in:android,ios',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $request->user()->update([
            'fcm_token'   => $request->fcm_token,
            'device_type' => $request->device_type,
        ]);

        return $this->success(null, 'FCM token updated');
    }

    /**
     * DELETE /api/auth/account
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();
        return $this->success(null, 'Account deleted successfully');
    }

    /**
     * POST /api/auth/forgot-password
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        // In production: send reset email via Laravel Password::sendResetLink
        return $this->success(null, 'If this email is registered, a reset link has been sent.');
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    private function userResource(User $user): array
    {
        $subscription = $user->activeSubscription ?? $user->activeSubscription()->with('plan')->first();

        return [
            'id'                       => $user->id,
            'name'                     => $user->name,
            'email'                    => $user->email,
            'phone'                    => $user->phone,
            'avatar_url'               => $user->avatar_url,
            'role'                     => $user->role,
            'status'                   => $user->status,
            'language'                 => $user->language,
            'is_premium'               => $user->isPremium(),
            'remaining_free_analyses'  => $user->remainingFreeAnalyses(),
            'subscription'             => $subscription ? [
                'id'       => $subscription->id,
                'status'   => $subscription->status,
                'ends_at'  => $subscription->ends_at,
                'plan'     => $subscription->plan ? [
                    'id'     => $subscription->plan->id,
                    'name'   => $subscription->plan->name,
                    'slug'   => $subscription->plan->slug,
                ] : null,
            ] : null,
            'created_at' => $user->created_at,
        ];
    }
}
