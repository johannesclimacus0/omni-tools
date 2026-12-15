<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\HomeworkRequest;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources\HomeworkTaskResource;

class HomeworkController
{
    public function __construct(
        private GetHomework $getHomework,
    ) {}

    public function __invoke(HomeworkRequest $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId)) {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $query = new HomeworkQuery(
            sessionId: $sessionId,
            groupId: $request->integer('groupId'),
            subjectId: $request->integer('subjectId'),
            limit: $request->integer('limit', 10),
            offset: $request->integer('offset'),
        );

        try {
            $items = $this->getHomework->execute($query);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        return HomeworkTaskResource::collection($items)->response();
    }
}
