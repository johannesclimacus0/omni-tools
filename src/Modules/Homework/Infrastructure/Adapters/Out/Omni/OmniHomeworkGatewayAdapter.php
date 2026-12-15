<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\Mapping\HomeworkMapper;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;
use RuntimeException;

final readonly class OmniHomeworkGatewayAdapter implements HomeworkGateway
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private RedisOmniSessionStore $sessionStore,
        private HomeworkMapper $mapper,
    ) {}

    /** @return list<HomeworkTaskDTO> */
    public function getHomework(HomeworkQuery $query): array
    {
        $session = $this->sessionStore->get($query->sessionId);

        $response = $this->httpClient
            ->create($session->cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $session->idLocalHash,
                'X-CSRF-Token' => $session->csrf,
            ])
            ->post('/homework/get-homeworks', [
                'id_tgroups' => (string) $query->groupId,
                'id_spec' => (string) $query->subjectId,
                'source' => '1',
                'id_base_spec' => null,
                'limit' => $query->limit,
                'offset' => $query->offset,
                'type' => 0,
                'month' => '',
                'year' => '',
                'transferred' => false,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Failed to retrieve Omni homeworks.');
        }

        return $this->mapper->mapHomeworks($response->json());
    }

    public function getNewHomeworks(string $sessionId): array
    {
        $session = $this->sessionStore->get($sessionId);

        $response = $this->httpClient
            ->create($session->cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $session->idLocalHash,
            ])
            ->send('POST', '/homework/get-new-homeworks', [
                'body' => '',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException(
                'Failed to retrieve new Omni homeworks.',
            );
        }

        return $this->mapper->mapNewHomeworks($response->json());
    }
}
