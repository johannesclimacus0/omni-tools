<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReportRequest extends FormRequest
{
    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'month' => 'required_with:year|integer|between:1,12',
            'year' => 'required_with:month|integer|between:1,9999',
        ];
    }
}
