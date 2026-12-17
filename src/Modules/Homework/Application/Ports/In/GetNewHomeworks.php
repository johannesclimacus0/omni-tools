<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;

interface GetNewHomeworks
{
    /** @return list<NewHomeworkDTO> */
    public function execute(string $sessionId): array;
}
