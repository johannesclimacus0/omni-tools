<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\Out;

use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;

interface OmniAccountRepository
{
    public function link(int $userId, TeacherProfileDTO $profile): OmniAccountDTO;

    /** @return list<OmniAccountDTO> */
    public function findAllByUser(int $userId): array;

    public function findById(int $userId, int $id): ?OmniAccountDTO;

    public function unlink(int $userId, int $id): bool;
}
