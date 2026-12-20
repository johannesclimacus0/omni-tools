<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\UpdatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\UpdatePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class UpdatePaymentRateHandler implements UpdatePaymentRate
{
    public function __construct(
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(UpdatePaymentRateCommand $command): PaymentRateDTO
    {
        $this->validator->validateUserId($command->userId);
        $this->validator->validateId($command->id);
        $this->validator->validateRate($command->amount, $command->unit);

        return $this->repository->update(
            userId: $command->userId,
            id: $command->id,
            amount: $command->amount,
            unit: $command->unit,
            effectiveFrom: $command->effectiveFrom,
        ) ?? throw new PaymentRateNotFoundException(
            'Payment rate not found.',
        );
    }
}
