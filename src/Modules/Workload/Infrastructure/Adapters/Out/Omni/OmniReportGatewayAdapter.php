<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\Mapping\ReportMapper;
use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniRequestException;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;

class OmniReportGatewayAdapter implements ReportGateway
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private RedisOmniSessionStore $sessionStore,
        private ReportMapper $reportMapper,
    ) {}

    public function getReport(ReportQuery $query): ReportDTO
    {
        $session = $this->sessionStore->get($query->sessionId);

        $response = $this->httpClient
            ->create($session->cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $session->idLocalHash,
                'X-CSRF-Token' => $session->csrf,
            ])
            ->post('/report/get-report', [
                'month' => (string) $query->month,
                'year' => (string) $query->year,
                'activityTypeId' => null,
                'entityId' => null,
            ]);

        if (! $response->successful()) {
            throw new OmniRequestException(
                operation: 'POST /report/get-report',
                status: $response->status(),
            );
        }

        try {
            return $this->reportMapper->map($response->json());
        } catch (MappingException $exception) {
            throw new OmniInvalidResponseException(
                'Invalid Omni report response.',
                previous: $exception,
            );
        }
    }
}
