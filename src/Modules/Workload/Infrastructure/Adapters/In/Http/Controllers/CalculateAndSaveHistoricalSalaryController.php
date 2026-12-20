<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveHistoricalSalaryCommand;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveHistoricalSalary;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateHistoricalSalaryRequest;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final class CalculateAndSaveHistoricalSalaryController
{
    public function __invoke(CalculateHistoricalSalaryRequest $request, CalculateAndSaveHistoricalSalary $calculateAndSave): JsonResponse
    {
        $userId = AuthenticatedUserResolver::requireId($request);
        $sessionId = OmniSessionResolver::requireId($request, $userId);

        $id = $calculateAndSave->execute(
            new CalculateAndSaveHistoricalSalaryCommand(
                query: $request->toQuery($userId, $sessionId),
            ),
        );

        return response()->json(['data' => ['id' => $id]], 201)
            ->header('Location', route('salary-calculations.show', ['id' => $id]))
            ->header('Cache-Control', 'private, no-store');
    }
}
