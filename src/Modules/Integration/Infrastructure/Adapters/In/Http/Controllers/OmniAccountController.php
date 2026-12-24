<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use OmniTools\Modules\Integration\Application\Commands\LinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\Commands\UnlinkOmniAccountCommand;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccounts;
use OmniTools\Modules\Integration\Application\Ports\In\LinkOmniAccount;
use OmniTools\Modules\Integration\Application\Ports\In\UnlinkOmniAccount;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountsQuery;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\OmniAccountResource;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support\OmniAccountHttpContext;
use OmniTools\Shared\Infrastructure\Http\Support\AuthenticatedUserResolver;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniConnectionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final class OmniAccountController
{
    public function index(Request $request, GetOmniAccounts $getOmniAccounts): JsonResponse
    {
        Gate::authorize('viewAny', OmniAccountDTO::class);

        $accounts = $getOmniAccounts->execute(
            new GetOmniAccountsQuery(AuthenticatedUserResolver::requireId($request)),
        );

        return OmniAccountResource::collection($accounts)->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, OmniAccountHttpContext $context, string $id): JsonResponse
    {
        return OmniAccountResource::make($context->requireAccount($request, $id, 'view'))->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request, LinkOmniAccount $linkOmniAccount): JsonResponse
    {
        Gate::authorize('create', OmniAccountDTO::class);

        $userId = AuthenticatedUserResolver::requireId($request);
        $sessionId = OmniSessionResolver::requireId($request, $userId);
        $accountId = OmniSessionResolver::activeAccountId($request, $userId)
            ?? throw new OmniConnectionRequiredException('Omni connection required.');

        $account = $linkOmniAccount->execute(new LinkOmniAccountCommand($userId, $accountId, $sessionId));

        return OmniAccountResource::make($account)->response()
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(
        Request $request,
        OmniAccountHttpContext $context,
        UnlinkOmniAccount $unlinkOmniAccount,
        string $id,
    ): Response {
        $account = $context->requireAccount($request, $id, 'delete');

        $unlinkOmniAccount->execute(new UnlinkOmniAccountCommand($account->userId, $account->id));

        if (OmniSessionResolver::activeAccountId($request, $account->userId) === $account->id) {
            OmniSessionResolver::forget($request);
        }

        return response()->noContent()->header('Cache-Control', 'private, no-store');
    }
}
