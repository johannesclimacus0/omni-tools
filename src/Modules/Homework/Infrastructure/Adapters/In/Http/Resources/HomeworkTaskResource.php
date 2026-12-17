<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;

final class HomeworkTaskResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     groupId: int,
     *     title: string,
     *     date: string,
     *     comment: string|null,
     *     fileUrl: string|null,
     *     overdue: bool,
     *     submissions: AnonymousResourceCollection,
     * }
     */
    public function toArray(Request $request): array
    {
        $task = $this->resource;

        if (! $task instanceof HomeworkTaskDTO) {
            throw new LogicException('HomeworkTaskResource expects HomeworkTaskDTO.');
        }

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
