<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\ReportRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\ReportResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class ReportController
{
    public function __construct(
        private GetReport $getReport,
    ) {}

    public function __invoke(ReportRequest $request): JsonResponse
    {
        $sessionId = OmniSessionResolver::requireId($request);

        $now = CarbonImmutable::now(
            Config::string('omni.timezone'),
        );

        $query = new ReportQuery(
            sessionId: $sessionId,
            month: $request->integer('month', $now->month),
            year: $request->integer('year', $now->year),
        );

        $report = $this->getReport->execute($query);

        return ReportResource::make($report)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
