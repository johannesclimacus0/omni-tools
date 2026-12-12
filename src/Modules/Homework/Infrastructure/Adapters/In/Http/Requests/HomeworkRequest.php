<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class HomeworkRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'groupId' => 'required|integer',
            'subjectId' => 'required|integer',
            'limit' => 'sometimes|integer',
            'offset' => 'sometimes|integer',
        ];
    }
}
