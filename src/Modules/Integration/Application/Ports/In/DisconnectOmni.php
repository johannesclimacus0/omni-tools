<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

interface DisconnectOmni
{
    public function execute(string $sessionId): void;
}
