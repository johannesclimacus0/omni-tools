<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateHistoricalSalary;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateHistoricalSalaryRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\HistoricalSalaryResource;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class CalculateHistoricalSalaryController
{
    public function __construct(
        private CalculateHistoricalSalary $calculateHistoricalSalary,
    ) {}

    public function __invoke(CalculateHistoricalSalaryRequest $request): JsonResponse
    {
        $result = $this->calculateHistoricalSalary->execute(
            $request->toQuery(
                AuthenticatedUserResolver::requireId($request),
                OmniSessionResolver::requireId($request),
            ),
        );

        return HistoricalSalaryResource::make($result)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
