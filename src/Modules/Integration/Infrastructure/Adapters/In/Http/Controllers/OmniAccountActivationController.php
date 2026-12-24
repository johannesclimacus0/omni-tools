<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\Commands\ActivateOmniAccountCommand;
use OmniTools\Modules\Integration\Application\Ports\In\ActivateOmniAccount;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\OmniAccountResource;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support\OmniAccountHttpContext;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class OmniAccountActivationController
{
    public function __construct(
        private OmniAccountHttpContext $context,
        private ActivateOmniAccount $activateOmniAccount,
    ) {}

    public function __invoke(Request $request, string $id): JsonResponse
    {
        $account = $this->context->requireAccount($request, $id, 'update');
        $this->context->requireBrowser($request, $account->userId);

        $selection = $this->activateOmniAccount->execute(new ActivateOmniAccountCommand($account->userId, $account->id));

        OmniSessionResolver::attach($request, $selection->sessionId, $selection->account->id);

        return OmniAccountResource::make($selection->account)->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
