<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources\NewHomeworkResource;

final readonly class GetNewHomeworksController
{
    public function __construct(
        private GetNewHomeworks $getNewHomeworks,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || trim($sessionId) === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $homeworks = $this->getNewHomeworks->execute($sessionId);

        return NewHomeworkResource::collection($homeworks)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
