<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;

final class ConnectOmniRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'username' => 'required|string',
            'password' => 'required|string',
        ];
    }

    public function credentials(): CredentialsDTO
    {
        return new CredentialsDTO(
            username: $this->string('username')->toString(),
            password: $this->string('password')->toString(),
        );
    }
}
