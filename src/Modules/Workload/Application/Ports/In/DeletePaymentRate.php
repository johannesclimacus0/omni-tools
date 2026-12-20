<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\In;

use OmniTools\Modules\Workload\Application\Commands\DeletePaymentRateCommand;

interface DeletePaymentRate
{
    public function execute(DeletePaymentRateCommand $command): void;
}
