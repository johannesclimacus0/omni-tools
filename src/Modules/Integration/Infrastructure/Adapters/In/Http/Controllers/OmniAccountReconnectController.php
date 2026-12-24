<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Integration\Application\Commands\ReconnectOmniAccountCommand;
use OmniTools\Modules\Integration\Application\Ports\In\ReconnectOmniAccount;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Requests\ReconnectOmniAccountRequest;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\OmniAccountResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class OmniAccountReconnectController
{
    public function __construct(
        private ReconnectOmniAccount $reconnectOmniAccount,
    ) {}

    public function __invoke(ReconnectOmniAccountRequest $request): JsonResponse
    {
        $account = $request->account();

        $result = $this->reconnectOmniAccount->execute(
            new ReconnectOmniAccountCommand($account->userId, $account->id, $request->credentials()),
        );

        OmniSessionResolver::attach($request, $result->sessionId, $account->id);

        return OmniAccountResource::make($account)->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
