<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\HistoricalSalaryResultDTO;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodDTO;
use OmniTools\Modules\Workload\Application\Exceptions\MissingPaymentRateException;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationOverflowException;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateHistoricalSalary;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Queries\CalculateHistoricalSalaryQuery;
use OmniTools\Modules\Workload\Application\Services\PaymentRateTimeline;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;
use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;
use OverflowException;

final readonly class CalculateHistoricalSalaryHandler implements CalculateHistoricalSalary
{
    public function __construct(
        private GetReport $getReport,
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(CalculateHistoricalSalaryQuery $query): HistoricalSalaryResultDTO
    {
        $this->validator->validateUserId($query->userId);

        $report = $this->getReport->execute($query->reportQuery);

        $timeline = new PaymentRateTimeline($this->repository->findAllByUser($query->userId));

        try {
            $groups = $this->groupLessons($report->lessons, $timeline);

            $periods = [];
            $totals = [];

            $totalDuration = DurationVO::fromSeconds(0);

            foreach ($groups as $group) {
                $rate = $group['rate'];
                $duration = $group['duration'];

                $salary = PaymentRateVO::fromUnit($rate->amount, $rate->unit)->calculate($duration);

                $periods[] = new SalaryPeriodDTO(
                    paymentRate: $rate,
                    lessonCount: $group['lessonCount'],
                    duration: $duration,
                    salary: $salary,
                );

                $totalDuration = $totalDuration->add($duration);

                $currency = $salary->currency->value;

                $totals[$currency] = isset($totals[$currency]) ? $totals[$currency]->add($salary) : $salary;
            }

            ksort($totals);

            return new HistoricalSalaryResultDTO(
                month: $query->reportQuery->month,
                year: $query->reportQuery->year,
                lessonCount: count($report->lessons),
                duration: $totalDuration,
                periods: $periods,
                totals: array_values($totals),
                sourceOmniAccount: $report->sourceOmniAccount,
            );
        } catch (OverflowException $e) {
            throw new SalaryCalculationOverflowException('Salary calculation overflow.', previous: $e);
        }
    }

    /**
     * @param  list<ReportLessonDTO>  $lessons
     * @return array<int, array{
     *     rate: PaymentRateDTO,
     *     duration: DurationVO,
     *     lessonCount: int,
     * }>
     */
    private function groupLessons(array $lessons, PaymentRateTimeline $timeline): array
    {
        $groups = [];

        foreach ($lessons as $lesson) {
            $rate = $timeline->resolve($lesson->date) ?? throw new MissingPaymentRateException($lesson->date);

            $duration = DurationVO::fromSeconds($lesson->durationSeconds);

            if (! isset($groups[$rate->id])) {
                $groups[$rate->id] = [
                    'rate' => $rate,
                    'duration' => $duration,
                    'lessonCount' => 1,
                ];

                continue;
            }

            $groups[$rate->id]['duration'] = $groups[$rate->id]['duration']->add($duration);

            $groups[$rate->id]['lessonCount']++;
        }

        uasort($groups, static fn (array $first, array $second): int => $first['rate']->effectiveFrom->format('Y-m-d') <=> $second['rate']->effectiveFrom->format('Y-m-d'),
        );

        return $groups;
    }
}
