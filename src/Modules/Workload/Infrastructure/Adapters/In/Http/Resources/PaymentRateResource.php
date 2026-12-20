<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

final class PaymentRateResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     amount: int,
     *     currency: value-of<CurrencyEnum>,
     *     unit: value-of<PaymentUnitEnum>,
     *     effectiveFrom: string,
     * }
     */
    public function toArray(Request $request): array
    {
        $rate = $this->resource;

        if (! $rate instanceof PaymentRateDTO) {
            throw new LogicException('PaymentRateResource expects PaymentRateDTO.');
        }

        return [
            'id' => $rate->id,
            'amount' => $rate->amount->cents,
            'currency' => $rate->amount->currency->value,
            'unit' => $rate->unit->value,
            'effectiveFrom' => $rate->effectiveFrom->format('Y-m-d'),
        ];
    }
}
