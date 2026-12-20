<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\Commands\DeletePaymentRateCommand;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\DeletePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class DeletePaymentRateHandler implements DeletePaymentRate
{
    public function __construct(
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(DeletePaymentRateCommand $command): void
    {
        $this->validator->validateUserId($command->userId);
        $this->validator->validateId($command->id);

        if (! $this->repository->delete($command->userId, $command->id)) {
            throw new PaymentRateNotFoundException('Payment rate not found.');
        }
    }
}
