<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use OmniTools\Modules\Workload\Application\Commands\CreatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\Commands\DeletePaymentRateCommand;
use OmniTools\Modules\Workload\Application\Commands\UpdatePaymentRateCommand;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Ports\In\CreatePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\DeletePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRates;
use OmniTools\Modules\Workload\Application\Ports\In\UpdatePaymentRate;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRateQuery;
use OmniTools\Modules\Workload\Application\Queries\GetPaymentRatesQuery;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests\SavePaymentRateRequest;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources\PaymentRateResource;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Support\PaymentRateHttpContext;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;

final class PaymentRateController
{
    public function index(Request $request, GetPaymentRates $getPaymentRates): JsonResponse
    {
        Gate::authorize('viewAny', PaymentRateDTO::class);

        $rates = $getPaymentRates->execute(
            new GetPaymentRatesQuery(userId: AuthenticatedUserResolver::requireId($request)),
        );

        return PaymentRateResource::collection($rates)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, GetPaymentRate $getPaymentRate, string $id): JsonResponse
    {
        $rate = $getPaymentRate->execute(
            new GetPaymentRateQuery(
                userId: AuthenticatedUserResolver::requireId($request),
                id: PaymentRateHttpContext::rateId($id),
            ),
        );

        Gate::authorize('view', $rate);

        return PaymentRateResource::make($rate)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function store(SavePaymentRateRequest $request, CreatePaymentRate $createPaymentRate): JsonResponse
    {
        Gate::authorize('create', PaymentRateDTO::class);

        $rate = $createPaymentRate->execute(
            new CreatePaymentRateCommand(
                userId: AuthenticatedUserResolver::requireId($request),
                amount: $request->money(),
                unit: $request->unit(),
                effectiveFrom: $request->effectiveFrom(),
            ),
        );

        return PaymentRateResource::make($rate)
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('payment-rates.show', [
                'id' => $rate->id,
            ]))
            ->header('Cache-Control', 'private, no-store');
    }

    public function update(
        SavePaymentRateRequest $request,
        GetPaymentRate $getPaymentRate,
        UpdatePaymentRate $updatePaymentRate,
        string $id,
    ): JsonResponse {
        $userId = AuthenticatedUserResolver::requireId($request);
        $rateId = PaymentRateHttpContext::rateId($id);

        $rate = $getPaymentRate->execute(
            new GetPaymentRateQuery(
                userId: $userId,
                id: $rateId,
            ),
        );

        Gate::authorize('update', $rate);

        $updatedRate = $updatePaymentRate->execute(
            new UpdatePaymentRateCommand(
                userId: $userId,
                id: $rateId,
                amount: $request->money(),
                unit: $request->unit(),
                effectiveFrom: $request->effectiveFrom(),
            ),
        );

        return PaymentRateResource::make($updatedRate)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(
        Request $request,
        GetPaymentRate $getPaymentRate,
        DeletePaymentRate $deletePaymentRate,
        string $id,
    ): Response {
        $userId = AuthenticatedUserResolver::requireId($request);
        $rateId = PaymentRateHttpContext::rateId($id);

        $rate = $getPaymentRate->execute(
            new GetPaymentRateQuery(
                userId: $userId,
                id: $rateId,
            ),
        );

        Gate::authorize('delete', $rate);

        $deletePaymentRate->execute(
            new DeletePaymentRateCommand(
                userId: $userId,
                id: $rateId,
            ),
        );

        return response()->noContent()
            ->header('Cache-Control', 'private, no-store');
    }
}
