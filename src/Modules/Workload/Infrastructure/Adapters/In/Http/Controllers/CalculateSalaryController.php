<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateSalaryRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\SalaryResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class CalculateSalaryController
{
    public function __construct(
        private CalculateSalary $calculateSalary,
    ) {}

    public function __invoke(CalculateSalaryRequest $request): JsonResponse
    {
        $sessionId = OmniSessionResolver::requireId($request);
        $unit = PaymentUnitEnum::from($request->string('rate.unit')->toString());

        $result = $this->calculateSalary->execute($request->toQuery($sessionId, $unit));

        return SalaryResource::make($result, $unit)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
