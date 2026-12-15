<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Mapping;

use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;

final class TeacherProfileMapper
{
    public function map(mixed $data): TeacherProfileDTO
    {
        if (! is_array($data)) {
            throw new MappingException('Invalid teacher profile.');
        }

        $externalId = filter_var($data['id_teach'] ?? null, FILTER_VALIDATE_INT);

        $fullName = $data['fio_teach'] ?? null;

        if (! is_int($externalId) || ! is_string($fullName)) {
            throw new MappingException('Invalid teacher profile.');
        }

        return new TeacherProfileDTO(
            externalId: $externalId,
            fullName: $fullName,
            position: $this->optionalString($data['post_teach'] ?? null),
            corporateEmail: $this->optionalString($data['corp_email_teach'] ?? null),
            photoUrl: $this->optionalString($data['photo_pas'] ?? null),
        );
    }

    private function optionalString(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }
}
