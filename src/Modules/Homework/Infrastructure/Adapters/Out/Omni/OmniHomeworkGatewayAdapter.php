<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Homework\Application\DTO\HomeworkResultDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Omni\Mapping\HomeworkMapper;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniResponseMapper;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;

final readonly class OmniHomeworkGatewayAdapter implements HomeworkGateway
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private RedisOmniSessionStore $sessionStore,
        private HomeworkMapper $mapper,
    ) {}

    /** @return HomeworkResultDTO<HomeworkTaskDTO> */
    public function getHomework(HomeworkQuery $query): HomeworkResultDTO
    {
        return $this->sessionStore->withSession($query->sessionId, function (OmniSession $session) use ($query): HomeworkResultDTO {
            $endpoint = '/homework/get-homeworks';

            $data = $this->httpClient->post(
                session: $session,
                endpoint: $endpoint,
                data: [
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
                ],
            );

            $items = OmniResponseMapper::map(
                $data,
                $this->mapper->mapHomeworks(...),
                $endpoint,
            );

            return new HomeworkResultDTO($items, $session->account);
        });
    }

    /** @return HomeworkResultDTO<NewHomeworkDTO> */
    public function getNewHomeworks(string $sessionId): HomeworkResultDTO
    {
        return $this->sessionStore->withSession($sessionId, function (OmniSession $session): HomeworkResultDTO {
            $endpoint = '/homework/get-new-homeworks';

            $data = $this->httpClient->postEmpty(
                session: $session,
                endpoint: $endpoint,
                withCsrf: false,
            );

            $items = OmniResponseMapper::map(
                $data,
                $this->mapper->mapNewHomeworks(...),
                $endpoint,
            );

            return new HomeworkResultDTO($items, $session->account);
        });
    }
}
