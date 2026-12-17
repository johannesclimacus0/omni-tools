<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Homework\Application\Commands\ExportHomeworkCommand;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support\HomeworkQueryRules;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support\ValidatedIdList;

final class ExportHomeworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            ...HomeworkQueryRules::rules(),
            'taskIds' => sprintf(
                'required|array|list|min:1|max:%d',
                ExportHomeworkCommand::MAX_TASK_IDS,
            ),
            'taskIds.*' => 'required|integer|min:1|distinct',
        ];
    }

    /** @return list<positive-int> */
    public function taskIds(): array
    {
        return ValidatedIdList::from(
            $this->validated('taskIds'),
        );
    }
}
