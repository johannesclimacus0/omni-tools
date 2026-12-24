<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\OmniAccountResource;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support\ActiveOmniAccountResolver;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;

final readonly class ActiveOmniAccountController
{
    public function __construct(
        private ActiveOmniAccountResolver $activeAccount,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $account = $this->activeAccount->find($request, AuthenticatedUserResolver::requireId($request))
            ?? throw new OmniAccountNotFoundException('Omni account not found.');

        Gate::authorize('view', $account);

        return OmniAccountResource::make($account)->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
