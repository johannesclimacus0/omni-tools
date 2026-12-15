<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\TeacherProfileResource;

final readonly class GetOmniProfileController
{
    public function __construct(
        private GetOmniProfile $getOmniProfile,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || trim($sessionId) === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $profile = $this->getOmniProfile->execute($sessionId);

        return TeacherProfileResource::make($profile)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
