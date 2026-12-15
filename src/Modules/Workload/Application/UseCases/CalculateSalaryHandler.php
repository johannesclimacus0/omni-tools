<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\CalculateSalaryQuery;
use OmniTools\Modules\Workload\Application\DTO\ReportLesson;
use OmniTools\Modules\Workload\Application\DTO\SalaryResult;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Domain\Services\SalaryCalculator;
use OmniTools\Modules\Workload\Domain\ValueObjects\Duration;

final readonly class CalculateSalaryHandler implements CalculateSalary
{
    public function __construct(
        private GetReport $getReport,
        private SalaryCalculator $salaryCalculator,
    ) {}

    public function execute(CalculateSalaryQuery $query): SalaryResult
    {
        $report = $this->getReport->execute($query->reportQuery);

        $durations = array_map(
            static fn (ReportLesson $lesson): Duration => Duration::fromSeconds($lesson->durationSeconds),
            $report->lessons,
        );

        $totalDuration = $this->salaryCalculator->calculateTotalDuration($durations);

        $salary = $this->salaryCalculator->calculate($durations, $query->paymentRate,);

        return new SalaryResult(
            month: $query->reportQuery->month,
            year: $query->reportQuery->year,
            lessonCount: count($report->lessons),
            duration: $totalDuration,
            paymentRate: $query->paymentRate,
            salary: $salary,
        );
    }
}
