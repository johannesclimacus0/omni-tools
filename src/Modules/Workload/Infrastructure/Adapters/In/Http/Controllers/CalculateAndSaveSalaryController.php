<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Workload\Application\Commands\CalculateAndSaveSalaryCommand;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveSalary;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\CalculateSalaryRequest;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final class CalculateAndSaveSalaryController
{
    public function __invoke(CalculateSalaryRequest $request, CalculateAndSaveSalary $calculateAndSave): JsonResponse
    {
        $userId = AuthenticatedUserResolver::requireId($request);
        $sessionId = OmniSessionResolver::requireId($request, $userId);

        $id = $calculateAndSave->execute(
            new CalculateAndSaveSalaryCommand(
                userId: $userId,
                query: $request->toQuery($sessionId, PaymentUnitEnum::from($request->string('rate.unit')->toString())),
            ),
        );

        return response()->json(['data' => ['id' => $id]], 201)
            ->header('Location', route('salary-calculations.show', ['id' => $id]))
            ->header('Cache-Control', 'private, no-store');
    }
}
