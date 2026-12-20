<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Workload\Application\Queries\CalculateHistoricalSalaryQuery;
use OmniTools\Modules\Workload\Application\Queries\ReportQuery;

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

    public function toQuery(int $userId, string $sessionId): CalculateHistoricalSalaryQuery
    {
        return new CalculateHistoricalSalaryQuery(
            userId: $userId,
            reportQuery: new ReportQuery(
                sessionId: $sessionId,
                month: $this->integer('month'),
                year: $this->integer('year'),
            ),
        );
    }
}
