<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Support\AuthenticatedUserResolver;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateHistoricalSalary;
use OmniTools\Modules\Workload\Application\Queries\CalculateHistoricalSalaryQuery;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateHistoricalSalaryRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\HistoricalSalaryResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class CalculateHistoricalSalaryController
{
    public function __construct(
        private CalculateHistoricalSalary $calculateHistoricalSalary,
    ) {}

    public function __invoke(CalculateHistoricalSalaryRequest $request): JsonResponse
    {
        $result = $this->calculateHistoricalSalary->execute(
            new CalculateHistoricalSalaryQuery(
                userId: AuthenticatedUserResolver::requireId($request),
                reportQuery: new ReportQuery(
                    sessionId: OmniSessionResolver::requireId($request),
                    month: $request->integer('month'),
                    year: $request->integer('year'),
                ),
            ),
        );

        return HistoricalSalaryResource::make($result)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
