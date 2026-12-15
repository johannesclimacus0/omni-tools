<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\ReportRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\ReportResource;
use RuntimeException;

class ReportController
{
    public function __construct(
        private GetReport $getReport,
    ) {}

    public function __invoke(ReportRequest $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId)) {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $now = CarbonImmutable::now(Config::string('omni.timezone'));

        $query = new ReportQuery(
            sessionId: $sessionId,
            month: $request->integer('month', $now->month),
            year: $request->integer('year', $now->year),
        );

        try {
            $report = $this->getReport->execute($query);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (ConnectionException|RuntimeException) {
            return response()->json([
                'message' => 'Failed to retrieve workload report.',
            ], 502);
        }

        return ReportResource::make($report)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
