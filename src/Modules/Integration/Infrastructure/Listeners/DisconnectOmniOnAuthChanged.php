<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionStorageException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class DisconnectOmniOnAuthChanged
{
    public function __construct(
        private Request $request,
        private DisconnectOmni $disconnectOmni,
    ) {}

    public function handle(Login|Logout $event): void
    {
        if ($event->guard !== 'web') {
            return;
        }

        $sessionId = OmniSessionResolver::detach($this->request);

        if ($sessionId === null || OmniSessionResolver::isAccountReference($sessionId)) {
            return;
        }

        try {
            $this->disconnectOmni->execute($sessionId);
        } catch (OmniSessionStorageException $e) {
            report($e);
        }
    }
}
