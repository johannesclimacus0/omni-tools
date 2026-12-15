<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\Ports\In\ConnectOmni;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources\TeacherProfileResource;

final readonly class ConnectOmniController
{
    public function __construct(
        private ConnectOmni $connectOmni,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $result = $this->connectOmni->execute(
            new CredentialsDTO(
                username: $request->string('username')->toString(),
                password: $request->string('password')->toString(),
            ),
        );

        $request->session()->regenerate(true);

        $request->session()->put(
            'omni.session_id',
            $result->sessionId,
        );

        return TeacherProfileResource::make($result->teacherProfile)
            ->response()
            ->header('Cache-Control', 'private, no-store');
    }
}
