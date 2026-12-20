<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRate;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRateQuery;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class GetPaymentRateHandler implements GetPaymentRate
{
    public function __construct(
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    public function execute(GetPaymentRateQuery $query): PaymentRateDTO
    {
        $this->validator->validateUserId($query->userId);
        $this->validator->validateId($query->id);

        return $this->repository->findById($query->userId, $query->id)
            ?? throw new PaymentRateNotFoundException('Payment rate not found.');
    }
}
