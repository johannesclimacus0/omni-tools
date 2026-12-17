<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support\HomeworkQueryRules;

final class HomeworkRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return HomeworkQueryRules::rules();
    }
}
