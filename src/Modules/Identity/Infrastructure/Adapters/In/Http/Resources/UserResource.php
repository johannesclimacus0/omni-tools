<?php

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /** @var string|null */
    public static $wrap = 'data';

    /**
     * Transform the resource into an array.
     *
     * @return array{id: int, name: string, email: string, email_verified_at: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
        ];
    }
}
