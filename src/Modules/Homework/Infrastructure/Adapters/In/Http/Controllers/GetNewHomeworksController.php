<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources\NewHomeworkResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class GetNewHomeworksController
{
    public function __construct(
        private GetNewHomeworks $getNewHomeworks,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = OmniSessionResolver::requireId($request);

        $homeworks = $this->getNewHomeworks->execute($sessionId);

        return NewHomeworkResource::collection($homeworks)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
