<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OmniTools\Modules\Integration\Application\Commands\DisconnectOmniAccountCommand;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmniAccount;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support\OmniAccountHttpContext;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class OmniAccountDisconnectController
{
    public function __construct(
        private OmniAccountHttpContext $context,
        private DisconnectOmniAccount $disconnectOmniAccount,
    ) {}

    public function __invoke(Request $request, string $id): Response
    {
        $account = $this->context->requireAccount($request, $id, 'update');

        $this->disconnectOmniAccount->execute(new DisconnectOmniAccountCommand($account->userId, $account->id));

        if (OmniSessionResolver::activeAccountId($request, $account->userId) === $account->id) {
            OmniSessionResolver::forgetAuthorization($request);
        }

        return response()->noContent()->header('Cache-Control', 'private, no-store');
    }
}
