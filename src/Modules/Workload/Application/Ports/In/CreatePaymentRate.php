<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\CreatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;

interface CreatePaymentRate
{
    public function execute(CreatePaymentRateCommand $command): PaymentRateDTO;
}
