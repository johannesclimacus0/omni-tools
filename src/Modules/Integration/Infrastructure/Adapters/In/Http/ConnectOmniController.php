<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;

class ConnectOmniController
{
    public function __construct(
        private ConnectOmni $connectOmni
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
    }
}
