<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\CreatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Ports\In\CreatePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class CreatePaymentRateHandler implements CreatePaymentRate
{
    public function __construct(
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(CreatePaymentRateCommand $command): PaymentRateDTO
    {
        $this->validator->validateUserId($command->userId);
        $this->validator->validateRate($command->amount, $command->unit);

        return $this->repository->create(
            userId: $command->userId,
            amount: $command->amount,
            unit: $command->unit,
            effectiveFrom: $command->effectiveFrom,
        );
    }
}
