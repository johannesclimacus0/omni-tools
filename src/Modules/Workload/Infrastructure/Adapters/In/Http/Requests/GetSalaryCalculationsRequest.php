<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationsQuery;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

final class GetSalaryCalculationsRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function validationData(): array
    {
        return $this->query->all();
    }

    /** @return array{year: string, month: string, mode: list<string|Enum>, page: string, perPage: string, sourceOmniAccountId: string} */
    public function rules(): array
    {
        return [
            'year' => 'sometimes|required|integer|between:1,9999',
            'month' => 'sometimes|required|integer|between:1,12',
            'mode' => ['sometimes', 'required', Rule::enum(SalaryCalculationModeEnum::class)],
            'page' => 'sometimes|required|integer|between:1,1000000',
            'sourceOmniAccountId' => 'sometimes|required|integer|min:1',
            'perPage' => 'sometimes|required|integer|between:1,100',
        ];
    }

    public function toQuery(int $userId): GetSalaryCalculationsQuery
    {
        /** @var array{year?: numeric-string, month?: numeric-string, mode?: value-of<SalaryCalculationModeEnum>, page?: numeric-string, perPage?: numeric-string, sourceOmniAccountId?: numeric-string} $filters */
        $filters = $this->validated();

        return new GetSalaryCalculationsQuery(
            userId: $userId,
            year: isset($filters['year']) ? (int) $filters['year'] : null,
            month: isset($filters['month']) ? (int) $filters['month'] : null,
            mode: isset($filters['mode']) ? SalaryCalculationModeEnum::from($filters['mode']) : null,
            page: (int) ($filters['page'] ?? 1),
            perPage: (int) ($filters['perPage'] ?? 20),
            sourceOmniAccountId: isset($filters['sourceOmniAccountId']) ? (int) $filters['sourceOmniAccountId'] : null,
        );
    }
}
