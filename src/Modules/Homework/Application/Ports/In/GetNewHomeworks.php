<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\DTO\NewHomework;

interface GetNewHomeworks
{
    /** @return list<NewHomework> */
    public function execute(string $sessionId): array;
}
