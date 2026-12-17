<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class GetScheduleRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d',
        ];
    }
}
