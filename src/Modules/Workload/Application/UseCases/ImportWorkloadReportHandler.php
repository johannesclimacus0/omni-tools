<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Application\Exceptions\WorkloadReportAccountMismatchException;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\In\ImportWorkloadReport;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadReportRepository;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ImportWorkloadReportHandler implements ImportWorkloadReport
{
    public function __construct(
        private GetReport $getReport,
        private WorkloadReportRepository $repository,
    ) {}

    public function execute(ReportQuery $query): void
    {
        $report = $this->getReport->execute($query);
        $account = $report->sourceOmniAccount ?? throw new InvalidQueryException('A linked Omni account is required to import a workload report.');

        if ($report->teacherId !== $account->externalId) {
            throw new WorkloadReportAccountMismatchException('The workload report does not match the linked Omni account.');
        }

        $this->repository->recordObservation($account, $report, new DateTimeImmutable);
    }
}
