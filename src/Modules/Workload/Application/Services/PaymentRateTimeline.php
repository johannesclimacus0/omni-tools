<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Services;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;

final readonly class PaymentRateTimeline
{
    /** @var list<PaymentRateDTO> */
    private array $rates;

    /** @param list<PaymentRateDTO> $rates */
    public function __construct(array $rates)
    {
        usort($rates, static fn (PaymentRateDTO $first, PaymentRateDTO $second): int => $second->effectiveFrom->format('Y-m-d') <=> $first->effectiveFrom->format('Y-m-d')
        );

        $this->rates = $rates;
    }

    public function resolve(DateTimeImmutable $date): ?PaymentRateDTO
    {
        $target = $date->format('Y-m-d');

        foreach ($this->rates as $rate) {
            if ($rate->effectiveFrom->format('Y-m-d') <= $target) {
                return $rate;
            }
        }

        return null;
    }
}
