<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingController
{
    public function index(): JsonResponse
    {
        $settings = Setting::query()->where('is_public', true)->get()->mapWithKeys(fn (Setting $setting): array => [$setting->key => match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'json' => json_decode($setting->value ?? 'null', true),
            default => $setting->value,
        }]);

        return response()->json(['data' => $settings]);
    }
}
