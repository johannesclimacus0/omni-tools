<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;

final class TeacherProfileResource extends JsonResource
{
    /**
     * @return array{
     *     externalId: int,
     *     fullName: string,
     *     position: string|null,
     *     corporateEmail: string|null,
     *     photoUrl: string|null,
     * }
     */
    public function toArray(Request $request): array
    {
        $profile = $this->resource;

        if (! $profile instanceof TeacherProfileDTO) {
            throw new LogicException('TeacherProfileResource expects TeacherProfileDTO.');
        }

        return [
            'externalId' => $profile->externalId,
            'fullName' => $profile->fullName,
            'position' => $profile->position,
            'corporateEmail' => $profile->corporateEmail,
            'photoUrl' => $profile->photoUrl,
        ];
    }
}
