<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Application\Validation\ReportQueryValidator;

final readonly class GetReportHandler implements GetReport
{
    public function __construct(
        private ReportGateway $reportGateway,
        private ReportQueryValidator $validator,
    ) {}

    public function execute(ReportQuery $query): ReportDTO
    {
        $this->validator->validate($query);

        return $this->reportGateway->getReport($query);
    }
}
