<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

final class CalculateSalaryRequest extends FormRequest
{
    /** @return array<string, string|list<string|Enum>> */
    public function rules(): array
    {
        return [
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|between:1,9999',
            'rate' => 'required|array',
            'rate.amount' => 'required|integer|min:0',
            'rate.currency' => ['required', Rule::enum(CurrencyEnum::class)],
            'rate.unit' => ['required', Rule::enum(PaymentUnitEnum::class)],
        ];
    }
}
