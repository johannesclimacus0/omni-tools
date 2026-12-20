<?php

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api\Settings;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PreferencesController
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [
                'timezone' => $request->user()->timezone,
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'timezone' => ['required', 'timezone'],
        ]);

        $user = $request->user();
        $user->update($validated);

        return response()->json([
            'data' => [
                'timezone' => $user->timezone,
            ],
        ]);
    }
}
