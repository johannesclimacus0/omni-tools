<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\Mapping\ReportMapper;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniResponseMapper;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;

final readonly class OmniReportGatewayAdapter implements ReportGateway
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private RedisOmniSessionStore $sessionStore,
        private ReportMapper $reportMapper,
    ) {}

    public function getReport(ReportQuery $query): ReportDTO
    {
        return $this->sessionStore->withSession($query->sessionId, function (OmniSession $session) use ($query): ReportDTO {
            $endpoint = '/report/get-report';

            $data = $this->httpClient->post(
                session: $session,
                endpoint: $endpoint,
                data: [
                    'month' => (string) $query->month,
                    'year' => (string) $query->year,
                    'activityTypeId' => null,
                    'entityId' => null,
                ],
            );

            return OmniResponseMapper::map(
                $data,
                $this->reportMapper->map(...),
                $endpoint,
            );
        },
        );
    }
}
