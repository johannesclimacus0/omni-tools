<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class OmniAccountHttpContext
{
    public function __construct(
        private GetOmniAccount $getOmniAccount,
    ) {}

    public function requireAccount(Request $request, string $id, string $ability): OmniAccountDTO
    {
        $accountId = filter_var($id, FILTER_VALIDATE_INT);

        if (! is_int($accountId) || $accountId <= 0) {
            throw new OmniAccountNotFoundException('Omni account not found.');
        }

        $account = $this->getOmniAccount->execute(
            new GetOmniAccountQuery(AuthenticatedUserResolver::requireId($request), $accountId),
        );

        Gate::authorize($ability, $account);

        return $account;
    }

    public function requireBrowser(Request $request, int $userId): void
    {
        OmniSessionResolver::ensureAvailable($request);

        if (OmniSessionResolver::resolveOwnerId($request) !== $userId) {
            throw new AuthenticationException;
        }
    }
}
