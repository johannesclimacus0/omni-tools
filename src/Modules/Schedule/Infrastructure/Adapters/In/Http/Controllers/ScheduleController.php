<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;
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

        if (! is_string($sessionId) || trim($sessionId) === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $timezone = Config::string('omni.timezone');

        $query = new ScheduleQuery(
            sessionId: $sessionId,
            from: CarbonImmutable::parse(
                $request->string('from')->toString(),
                $timezone,
            )->startOfDay(),
            to: CarbonImmutable::parse(
                $request->string('to')->toString(),
                $timezone,
            )->startOfDay(),
        );

        $items = $this->getSchedule->execute($query);

        return ScheduleItemResource::collection($items)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
