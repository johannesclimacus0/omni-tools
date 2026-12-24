<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support;

use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class ActiveOmniAccountResolver
{
    public function __construct(
        private GetOmniAccount $getOmniAccount,
    ) {}

    public function find(Request $request, int $userId): ?OmniAccountDTO
    {
        $accountId = OmniSessionResolver::activeAccountId($request, $userId);

        if ($accountId === null) {
            return null;
        }

        try {
            return $this->getOmniAccount->execute(new GetOmniAccountQuery($userId, $accountId));
        } catch (OmniAccountNotFoundException) {
            OmniSessionResolver::forget($request);

            return null;
        }
    }
}
