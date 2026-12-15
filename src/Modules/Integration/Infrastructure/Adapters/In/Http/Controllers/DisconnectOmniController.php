<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;

final readonly class DisconnectOmniController
{
    public function __construct(
        private DisconnectOmni $disconnectOmni,
    ) {}

    public function __invoke(Request $request): Response
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (is_string($sessionId)) {
            $this->disconnectOmni->execute($sessionId);

            $request->session()->forget('omni.session_id');
        }

        return response()->noContent();
    }
}
