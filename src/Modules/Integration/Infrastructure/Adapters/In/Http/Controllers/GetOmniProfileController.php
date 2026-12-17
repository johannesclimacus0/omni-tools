<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\TeacherProfileResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class GetOmniProfileController
{
    public function __construct(
        private GetOmniProfile $getOmniProfile,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $profile = $this->getOmniProfile->execute(
            OmniSessionResolver::requireId($request),
        );

        return TeacherProfileResource::make($profile)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
