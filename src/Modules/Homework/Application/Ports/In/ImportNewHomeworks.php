<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

interface ImportNewHomeworks
{
    public function execute(string $sessionId): void;
}
