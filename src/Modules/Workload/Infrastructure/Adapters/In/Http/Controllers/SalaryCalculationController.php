<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use OmniTools\Modules\Workload\Application\Commands\DeleteSalaryCalculationCommand;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationNotFoundException;
use OmniTools\Modules\Workload\Application\Ports\In\DeleteSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculations;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\GetSalaryCalculationsRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\SavedSalaryCalculationResource;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;

final class SalaryCalculationController
{
    public function index(GetSalaryCalculationsRequest $request, GetSalaryCalculations $getSalaryCalculations): JsonResponse
    {
        Gate::authorize('viewAny', SavedSalaryCalculationDTO::class);

        $page = $getSalaryCalculations->execute(
            $request->toQuery(AuthenticatedUserResolver::requireId($request)),
        );

        return SavedSalaryCalculationResource::collection($page->items)
            ->additional(['meta' => [
                'page' => $page->page,
                'perPage' => $page->perPage,
                'total' => $page->total,
                'lastPage' => $page->lastPage,
            ]])
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, GetSalaryCalculation $getSalaryCalculation, string $id): JsonResponse
    {
        $calculation = $getSalaryCalculation->execute(
            new GetSalaryCalculationQuery(
                userId: AuthenticatedUserResolver::requireId($request),
                id: $this->calculationId($id),
            ),
        );

        Gate::authorize('view', $calculation);

        return SavedSalaryCalculationResource::make($calculation)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(
        Request $request,
        GetSalaryCalculation $getSalaryCalculation,
        DeleteSalaryCalculation $deleteSalaryCalculation,
        string $id,
    ): Response {
        $userId = AuthenticatedUserResolver::requireId($request);
        $calculationId = $this->calculationId($id);

        $calculation = $getSalaryCalculation->execute(
            new GetSalaryCalculationQuery(
                userId: $userId,
                id: $calculationId,
            ),
        );

        Gate::authorize('delete', $calculation);

        $deleteSalaryCalculation->execute(
            new DeleteSalaryCalculationCommand(
                userId: $userId,
                id: $calculationId,
            ),
        );

        return response()->noContent()
            ->header('Cache-Control', 'private, no-store');
    }

    private function calculationId(string $id): int
    {
        $value = filter_var($id, FILTER_VALIDATE_INT);

        if (! is_int($value) || $value <= 0) {
            throw new SalaryCalculationNotFoundException('Salary calculation not found.');
        }

        return $value;
    }
}
