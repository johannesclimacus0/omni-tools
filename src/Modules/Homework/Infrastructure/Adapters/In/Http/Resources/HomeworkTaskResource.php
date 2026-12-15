<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;

final class HomeworkTaskResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var HomeworkTaskDTO $task */
        $task = $this->resource;

        return [
            'id' => $task->id,
            'groupId' => $task->groupId,
            'title' => $task->title,
            'date' => $task->date->format('Y-m-d'),
            'comment' => $task->comment,
            'fileUrl' => $task->fileUrl,
            'overdue' => $task->overdue,
            'submissions' => HomeworkSubmissionResource::collection(
                $task->submissions,
            ),
        ];
    }
}
