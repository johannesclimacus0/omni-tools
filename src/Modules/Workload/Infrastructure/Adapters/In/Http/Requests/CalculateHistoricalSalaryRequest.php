<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CalculateHistoricalSalaryRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'month' => 'required|integer:strict|between:1,12',
            'year' => 'required|integer:strict|between:1,9999',
        ];
    }
}
