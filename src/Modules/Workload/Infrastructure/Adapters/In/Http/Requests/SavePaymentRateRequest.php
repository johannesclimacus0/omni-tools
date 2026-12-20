<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final class SavePaymentRateRequest extends FormRequest
{
    /** @return array<string, string|list<string|Enum>> */
    public function rules(): array
    {
        return [
            'amount' => 'required|integer:strict|min:0',
            'currency' => ['required', Rule::enum(CurrencyEnum::class)],
            'unit' => ['required', Rule::enum(PaymentUnitEnum::class)],
            'effectiveFrom' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:0001-01-01',
                'before_or_equal:9999-12-31',
            ],
        ];
    }

    public function money(): MoneyVO
    {
        return new MoneyVO(
            cents: $this->integer('amount'),
            currency: CurrencyEnum::from($this->string('currency')->toString()),
        );
    }

    public function unit(): PaymentUnitEnum
    {
        return PaymentUnitEnum::from($this->string('unit')->toString());
    }

    public function effectiveFrom(): DateTimeImmutable
    {
        return new DateTimeImmutable(
            $this->string('effectiveFrom')->toString(),
            new DateTimeZone('UTC'),
        );
    }
}
