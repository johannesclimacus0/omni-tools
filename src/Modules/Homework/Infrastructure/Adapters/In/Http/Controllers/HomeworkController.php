<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\HomeworkRequest;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources\HomeworkTaskResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class HomeworkController
{
    public function __construct(
        private GetHomework $getHomework,
    ) {}

    public function __invoke(HomeworkRequest $request): JsonResponse
    {
        $sessionId = OmniSessionResolver::requireId($request);

        $query = new HomeworkQuery(
            sessionId: $sessionId,
            groupId: $request->integer('groupId'),
            subjectId: $request->integer('subjectId'),
            limit: $request->integer('limit', HomeworkQuery::DEFAULT_LIMIT),
            offset: $request->integer('offset', HomeworkQuery::DEFAULT_OFFSET),
        );

        $items = $this->getHomework->execute($query);

        return HomeworkTaskResource::collection($items)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
