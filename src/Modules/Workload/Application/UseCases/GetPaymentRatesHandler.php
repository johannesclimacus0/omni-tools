<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\UseCases;

use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRates;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRatesQuery;
use OmniTools\Modules\Workload\Application\Validation\PaymentRateValidator;

final readonly class GetPaymentRatesHandler implements GetPaymentRates
{
    public function __construct(
        private PaymentRateRepository $repository,
        private PaymentRateValidator $validator,
    ) {}

    /** @return list<PaymentRateDTO> */
    public function execute(GetPaymentRatesQuery $query): array
    {
        $this->validator->validateUserId($query->userId);

        return $this->repository->findAllByUser($query->userId);
    }
}
