<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

final class WorkloadPreferencesResource extends JsonResource
{
    /**
     * @return array{
     *     calculationMode: value-of<SalaryCalculationModeEnum>,
     *     defaultCurrency: value-of<CurrencyEnum>,
     *     defaultPaymentUnit: value-of<PaymentUnitEnum>,
     * }
     */
    public function toArray(Request $request): array
    {
        $preferences = $this->resource;

        if (! $preferences instanceof WorkloadPreferencesDTO) {
            throw new LogicException('WorkloadPreferencesResource expects WorkloadPreferencesDTO.');
        }

        return [
            'calculationMode' => $preferences->calculationMode->value,
            'defaultCurrency' => $preferences->defaultCurrency->value,
            'defaultPaymentUnit' => $preferences->defaultPaymentUnit->value,
        ];
    }
}
