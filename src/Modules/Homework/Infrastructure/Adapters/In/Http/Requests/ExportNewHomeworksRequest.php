<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use LogicException;

final class ExportNewHomeworksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'mode' => 'required|in:all,selected',
            'submissionIds' => 'required_if:mode,selected|prohibited_if:mode,all|array|list|min:1|max:100',
            'submissionIds.*' => 'required|integer|min:1|distinct',
        ];
    }

    /**
     * @return list<int>|null
     */
    public function submissionIds(): ?array
    {
        if ($this->input('mode') === 'all') {
            return null;
        }

        $ids = [];

        foreach ($this->array('submissionIds') as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT);

            if (! is_int($id) || $id <= 0) {
                throw new LogicException('Invalid validated submission ID.');
            }

            $ids[] = $id;
        }

        return $ids;
    }
}
