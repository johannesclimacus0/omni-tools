<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRateQuery;

interface GetPaymentRate
{
    public function execute(GetPaymentRateQuery $query): PaymentRateDTO;
}
