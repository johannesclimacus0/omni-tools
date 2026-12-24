<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Support\OmniAccountHttpContext;

final class ReconnectOmniAccountRequest extends FormRequest
{
    private OmniAccountDTO $account;

    public function authorize(OmniAccountHttpContext $context): bool
    {
        $id = $this->route('id');

        if (! is_string($id)) {
            throw new OmniAccountNotFoundException('Omni account not found.');
        }

        $this->account = $context->requireAccount($this, $id, 'update');
        $context->requireBrowser($this, $this->account->userId);

        return true;
    }

    public function account(): OmniAccountDTO
    {
        return $this->account;
    }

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
