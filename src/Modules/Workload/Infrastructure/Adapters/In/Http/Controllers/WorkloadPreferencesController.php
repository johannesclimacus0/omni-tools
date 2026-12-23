<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Workload\Application\Commands\UpdateWorkloadPreferencesCommand;
use OmniTools\Modules\Workload\Application\Ports\In\GetWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Ports\In\UpdateWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Queries\GetWorkloadPreferencesQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\UpdateWorkloadPreferencesRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\WorkloadPreferencesResource;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;

final class WorkloadPreferencesController
{
    public function show(
        Request $request,
        GetWorkloadPreferences $getWorkloadPreferences,
    ): JsonResponse {
        $preferences = $getWorkloadPreferences->execute(
            new GetWorkloadPreferencesQuery(
                userId: AuthenticatedUserResolver::requireId($request),
            ),
        );

        return WorkloadPreferencesResource::make($preferences)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function update(
        UpdateWorkloadPreferencesRequest $request,
        UpdateWorkloadPreferences $updateWorkloadPreferences,
    ): JsonResponse {
        $preferences = $updateWorkloadPreferences->execute(
            new UpdateWorkloadPreferencesCommand(
                userId: AuthenticatedUserResolver::requireId($request),
                preferences: $request->preferences(),
            ),
        );

        return WorkloadPreferencesResource::make($preferences)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
