<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Authorization\Policies;

use Illuminate\Auth\Access\Response;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;

final class SalaryCalculationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SavedSalaryCalculationDTO $calculation): Response
    {
        return $this->authorizeOwnership($user, $calculation);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function delete(User $user, SavedSalaryCalculationDTO $calculation): Response
    {
        return $this->authorizeOwnership($user, $calculation);
    }

    private function authorizeOwnership(User $user, SavedSalaryCalculationDTO $calculation): Response
    {
        return $user->id === $calculation->userId
            ? Response::allow()
            : Response::denyAsNotFound('Salary calculation not found.');
    }
}
