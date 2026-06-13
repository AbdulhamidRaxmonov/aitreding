<?php

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\AppSetting::get($key, $default);
    }
}

if (!function_exists('api_success')) {
    function api_success(mixed $data = null, string $message = 'Success', int $code = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $code);
    }
}

if (!function_exists('api_error')) {
    function api_error(string $message = 'Error', int $code = 400): \Illuminate\Http\JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $code);
    }
}
