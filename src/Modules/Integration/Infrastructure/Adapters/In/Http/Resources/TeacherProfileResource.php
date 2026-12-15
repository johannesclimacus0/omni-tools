<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;

/** @property-read TeacherProfileDTO $resource */
final class TeacherProfileResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'externalId' => $this->resource->externalId,
            'fullName' => $this->resource->fullName,
            'position' => $this->resource->position,
            'corporateEmail' => $this->resource->corporateEmail,
            'photoUrl' => $this->resource->photoUrl,
        ];
    }
}
