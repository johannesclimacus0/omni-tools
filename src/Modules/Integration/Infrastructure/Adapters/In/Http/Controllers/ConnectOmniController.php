<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Application\Ports\In\DisconnectOmni;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Requests\ConnectOmniRequest;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\TeacherProfileResource;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

final readonly class ConnectOmniController
{
    public function __construct(
        private ConnectOmni $connectOmni,
        private DisconnectOmni $disconnectOmni,
    ) {}

    public function __invoke(ConnectOmniRequest $request): JsonResponse
    {
        OmniSessionResolver::ensureAvailable($request);

        $prevSessionId = OmniSessionResolver::find($request);

        $result = $this->connectOmni->execute(
            new CredentialsDTO(
                username: $request->string('username')->toString(),
                password: $request->string('password')->toString(),
            ),
            OmniSessionResolver::resolveOwnerId($request),
        );

        if ($prevSessionId !== null && ! OmniSessionResolver::isAccountReference($prevSessionId)) {
            $this->disconnectOmni->execute($prevSessionId);
        }

        OmniSessionResolver::attach($request, $result->sessionId, $result->accountId);

        return TeacherProfileResource::make($result->teacherProfile)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
