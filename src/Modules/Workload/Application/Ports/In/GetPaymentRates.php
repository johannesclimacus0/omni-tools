<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRatesQuery;

interface GetPaymentRates
{
    /** @return list<PaymentRateDTO> */
    public function execute(GetPaymentRatesQuery $query): array;
}
