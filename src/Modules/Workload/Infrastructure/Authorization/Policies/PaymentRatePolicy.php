<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Authorization\Policies;

use Illuminate\Auth\Access\Response;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;

final class PaymentRatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PaymentRateDTO $paymentRate): Response
    {
        return $this->authorizeOwnership($user, $paymentRate);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, PaymentRateDTO $paymentRate): Response
    {
        return $this->authorizeOwnership($user, $paymentRate);
    }

    public function delete(User $user, PaymentRateDTO $paymentRate): Response
    {
        return $this->authorizeOwnership($user, $paymentRate);
    }

    private function authorizeOwnership(User $user, PaymentRateDTO $paymentRate): Response
    {
        return $user->id === $paymentRate->userId
            ? Response::allow()
            : Response::denyAsNotFound('Payment rate not found.');
    }
}
