<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use LogicException;

final class ExportHomeworkRequest extends FormRequest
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
            'groupId' => 'required|integer|min:1',
            'subjectId' => 'required|integer|min:1',
            'taskIds' => 'required|array|list|min:1|max:50',
            'taskIds.*' => 'required|integer|min:1|distinct',
            'limit' => 'sometimes|integer|min:1|max:50',
            'offset' => 'sometimes|integer|min:0',
        ];
    }

    /**
     * @return list<int>
     */
    public function taskIds(): array
    {
        $ids = [];

        foreach ($this->array('taskIds') as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT);

            if (! is_int($id) || $id <= 0) {
                throw new LogicException('Invalid validated task ID.');
            }

            $ids[] = $id;
        }

        return $ids;
    }
}
