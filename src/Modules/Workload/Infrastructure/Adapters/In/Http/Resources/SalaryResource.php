<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

final class SalaryResource extends JsonResource
{
    public function __construct(
        SalaryResultDTO $resource,
        private readonly PaymentUnitEnum $unit,
    ) {
        parent::__construct($resource);
    }

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var SalaryResultDTO $result */
        $result = $this->resource;

        return [
            'month' => $result->month,
            'year' => $result->year,
            'lessonCount' => $result->lessonCount,
            'durationSeconds' => $result->duration->toSeconds(),
            'academicHours' => $result->duration->toAcademicHours(),
            'rate' => [
                'amount' => $result->paymentRate->amount->cents,
                'currency' => $result->paymentRate->amount->currency->value,
                'unit' => $this->unit->value,
                'unitSeconds' => $result->paymentRate->unit->toSeconds(),
            ],
            'salary' => [
                'amount' => $result->salary->cents,
                'currency' => $result->salary->currency->value,
            ],
        ];
    }
}
