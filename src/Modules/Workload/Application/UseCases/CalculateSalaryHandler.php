<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationOverflowException;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Queries\CalculateSalaryQuery;
use OmniTools\Modules\Workload\Domain\Services\SalaryCalculator;
use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OverflowException;

final readonly class CalculateSalaryHandler implements CalculateSalary
{
    public function __construct(
        private GetReport $getReport,
        private SalaryCalculator $salaryCalculator,
    ) {}

    public function execute(CalculateSalaryQuery $query): SalaryResultDTO
    {
        $report = $this->getReport->execute($query->reportQuery);

        $durations = array_map(
            static fn (ReportLessonDTO $lesson): DurationVO => DurationVO::fromSeconds($lesson->durationSeconds),
            $report->lessons,
        );

        try {
            $totalDuration = $this->salaryCalculator->calculateTotalDuration($durations);

            $salary = $this->salaryCalculator->calculate($totalDuration,
                $query->paymentRate,
            );
        } catch (OverflowException $e) {
            throw new SalaryCalculationOverflowException('Salary calculation exceeds the supported range.', previous: $e);
        }

        return new SalaryResultDTO(
            month: $query->reportQuery->month,
            year: $query->reportQuery->year,
            lessonCount: count($report->lessons),
            duration: $totalDuration,
            paymentRate: $query->paymentRate,
            salary: $salary,
            sourceOmniAccount: $report->sourceOmniAccount,
        );
    }
}
