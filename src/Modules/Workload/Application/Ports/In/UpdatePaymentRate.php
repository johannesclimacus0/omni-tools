<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\UpdatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;

interface UpdatePaymentRate
{
    public function execute(UpdatePaymentRateCommand $command): PaymentRateDTO;
}
