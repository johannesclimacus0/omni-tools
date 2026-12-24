<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\Mapping\ReportMapper;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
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

            $report = OmniResponseMapper::map(
                $data,
                fn (mixed $payload): ReportDTO => $this->reportMapper->map($payload, $session->account),
                $endpoint,
            );

            if ($session->account !== null && $report->teacherId !== $session->account->externalId) {
                throw new OmniInvalidResponseException('The workload report does not match the authorized Omni account.');
            }

            $this->assertReportPeriod($report, $query);

            return $report;
        });
    }

    private function assertReportPeriod(ReportDTO $report, ReportQuery $query): void
    {
        $period = sprintf('%04d-%02d', $query->year, $query->month);

        if (
            $report->startsAt->format('Y-m') !== $period
            || $report->endsAt->format('Y-m') !== $period
            || $report->startsAt > $report->endsAt
        ) {
            throw new OmniInvalidResponseException('Omni report period does not match the requested period.');
        }

        foreach ($report->lessons as $lesson) {
            if ($lesson->date < $report->startsAt || $lesson->date > $report->endsAt) {
                throw new OmniInvalidResponseException('Omni report contains a lesson outside its period.');
            }
        }
    }
}
