<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class DisconnectOmniController
{
    public function __construct(
        private DisconnectOmni $disconnectOmni,
    ) {}

    public function __invoke(Request $request): Response
    {
        $sessionId = OmniSessionResolver::find($request);

        if ($sessionId !== null) {
            $this->disconnectOmni->execute($sessionId);

            OmniSessionResolver::forgetAuthorization($request);
        }

        return response()->noContent();
    }
}
