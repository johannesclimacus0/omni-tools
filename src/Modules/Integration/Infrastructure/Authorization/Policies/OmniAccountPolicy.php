<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Authorization\Policies;

use Illuminate\Auth\Access\Response;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;

final class OmniAccountPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, OmniAccountDTO $account): Response
    {
        return $this->authorizeOwnership($user, $account);
    }

    public function update(User $user, OmniAccountDTO $account): Response
    {
        return $this->authorizeOwnership($user, $account);
    }

    public function delete(User $user, OmniAccountDTO $account): Response
    {
        return $this->authorizeOwnership($user, $account);
    }

    private function authorizeOwnership(User $user, OmniAccountDTO $account): Response
    {
        return $user->id === $account->userId
            ? Response::allow()
            : Response::denyAsNotFound('Omni account not found.');
    }
}
