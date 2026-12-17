<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OmniTools\Modules\Homework\Application\Commands\ExportNewHomeworksCommand;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests\Support\ValidatedIdList;

final class ExportNewHomeworksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'mode' => 'required|in:all,selected',
            'submissionIds' => sprintf(
                'required_if:mode,selected|prohibited_if:mode,all|array|list|min:1|max:%d',
                ExportNewHomeworksCommand::MAX_SUBMISSION_IDS,
            ),
            'submissionIds.*' => 'required|integer|min:1|distinct',
        ];
    }

    /** @return list<positive-int>|null */
    public function submissionIds(): ?array
    {
        if ($this->validated('mode') === 'all') {
            return null;
        }

        return ValidatedIdList::from(
            $this->validated('submissionIds'),
        );
    }
}
