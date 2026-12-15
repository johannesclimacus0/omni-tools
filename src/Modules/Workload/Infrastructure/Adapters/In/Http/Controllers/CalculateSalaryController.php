<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Queries\CalculateSalaryQuery;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateSalaryRequest;
use OverflowException;
use RuntimeException;

final readonly class CalculateSalaryController
{
    public function __construct(
        private CalculateSalary $calculateSalary,
    ) {}

    public function __invoke(CalculateSalaryRequest $request): JsonResponse
    {
        if (! $request->hasSession()) {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || trim($sessionId) === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        try {
            $reportQuery = new ReportQuery(
                sessionId: $sessionId,
                month: $request->integer('month'),
                year: $request->integer('year'),
            );

            $unit = PaymentUnitEnum::from($request->string('rate.unit')->toString());

            $amount = new MoneyVO(
                cents: $request->integer('rate.amount'),
                currency: CurrencyEnum::from($request->string('rate.currency')->toString()),
            );

            $paymentRate = PaymentRateVO::fromUnit($amount, $unit);

            $result = $this->calculateSalary->execute(
                new CalculateSalaryQuery(
                    reportQuery: $reportQuery,
                    paymentRate: $paymentRate,
                ),
            );

            return response()->json([
                'month' => $result->month,
                'year' => $result->year,
                'lessonCount' => $result->lessonCount,
                'durationSeconds' => $result->duration->toSeconds(),
                'academicHours' => $result->duration->toAcademicHours(),
                'rate' => [
                    'amount' => $result->paymentRate->amount->cents,
                    'currency' => $result->paymentRate->amount->currency->value,
                    'unit' => $unit->value,
                    'unitSeconds' => $result->paymentRate->unit->toSeconds(),
                ],
                'salary' => [
                    'amount' => $result->salary->cents,
                    'currency' => $result->salary->currency->value,
                ],
            ], 200, [
                'Cache-Control' => 'private, no-store',
            ]);
        } catch (InvalidArgumentException|OverflowException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (ConnectionException|RuntimeException) {
            return response()->json([
                'message' => 'Failed to calculate salary.',
            ], 502);
        }
    }
}
