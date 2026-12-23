<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

final class UpdateWorkloadPreferencesRequest extends FormRequest
{
    /** @return array<string, list<string|Enum>> */
    public function rules(): array
    {
        return [
            'calculationMode' => ['required', Rule::enum(SalaryCalculationModeEnum::class)],
            'defaultCurrency' => ['required', Rule::enum(CurrencyEnum::class)],
            'defaultPaymentUnit' => ['required', Rule::enum(PaymentUnitEnum::class)],
        ];
    }

    public function preferences(): WorkloadPreferencesDTO
    {
        return new WorkloadPreferencesDTO(
            calculationMode: SalaryCalculationModeEnum::from(
                $this->string('calculationMode')->toString(),
            ),
            defaultCurrency: CurrencyEnum::from(
                $this->string('defaultCurrency')->toString(),
            ),
            defaultPaymentUnit: PaymentUnitEnum::from(
                $this->string('defaultPaymentUnit')->toString(),
            ),
        );
    }
}
