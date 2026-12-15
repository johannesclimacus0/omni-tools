<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use OmniTools\Modules\Schedule\Application\Ports\In\GetSchedule;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Requests\GetScheduleRequest;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Resources\ScheduleItemResource;

final readonly class ScheduleController
{
    public function __construct(
        private GetSchedule $getSchedule,
    ) {}

    public function __invoke(GetScheduleRequest $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId)) {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $timezone = new DateTimeZone('Asia/Vladivostok');

        $query = new ScheduleQuery(
            sessionId: $sessionId,
            from: new DateTimeImmutable(
                $request->string('from')->toString(),
                $timezone,
            ),
            to: new DateTimeImmutable(
                $request->string('to')->toString(),
                $timezone,
            ),
        );

        try {
            $items = $this->getSchedule->execute($query);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        return ScheduleItemResource::collection($items)->response();
    }
}
