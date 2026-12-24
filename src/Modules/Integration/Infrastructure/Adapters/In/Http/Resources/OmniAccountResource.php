<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;

final class OmniAccountResource extends JsonResource
{
    /** @return array{id: int, externalId: int, fullName: string} */
    public function toArray(Request $request): array
    {
        $account = $this->resource;

        if (! $account instanceof OmniAccountDTO) {
            throw new LogicException('OmniAccountResource expects OmniAccountDTO.');
        }

        return [
            'id' => $account->id,
            'externalId' => $account->externalId,
            'fullName' => $account->fullName,
        ];
    }
}
