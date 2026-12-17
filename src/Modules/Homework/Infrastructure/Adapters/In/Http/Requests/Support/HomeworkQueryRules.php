<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support;

use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;

final class HomeworkQueryRules
{
    private function __construct() {}

    /** @return array<string, string> */
    public static function rules(): array
    {
        return [
            'groupId' => 'required|integer|min:1',
            'subjectId' => 'required|integer|min:1',
            'limit' => sprintf(
                'sometimes|integer|between:%d,%d',
                HomeworkQuery::MIN_LIMIT,
                HomeworkQuery::MAX_LIMIT,
            ),
            'offset' => 'sometimes|integer|min:0',
        ];
    }
}
