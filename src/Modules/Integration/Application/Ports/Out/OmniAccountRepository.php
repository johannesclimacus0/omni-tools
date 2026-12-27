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

    public function findByIdForSynchronization(int $id): ?OmniAccountDTO;

    /**
     * @template T
     *
     * @param  callable(): T  $operation
     * @return T
     */
    public function withLockedOwner(int $userId, callable $operation): mixed;

    /**
     * @template T
     *
     * @param  callable(OmniAccountDTO): T  $operation
     * @return T
     */
    public function withLockedAccount(int $userId, int $id, callable $operation): mixed;

    public function unlink(int $userId, int $id): bool;
}
