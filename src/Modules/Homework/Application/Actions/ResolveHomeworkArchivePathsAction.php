<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItemDTO;

final readonly class ResolveHomeworkArchivePathsAction
{
    public function __construct(
        private GenerateHomeworkPathAction $generateHomeworkPath,
    ) {}

    /**
     * @param  list<HomeworkExportItemDTO>  $items
     * @return list<array{
     *     item: HomeworkExportItemDTO,
     *     directory: string
     * }>
     */
    public function execute(array $items): array
    {
        $assigned = [];
        $used = [];
        $resolved = [];

        foreach ($items as $item) {
            $submission = $item->submission;
            $segments = $this->generateHomeworkPath->directorySegments($item);

            $group = $this->allocateDirectory(
                parent: '',
                identity: 'group:'.$submission->groupName,
                name: $segments['group'],
                suffix: 'group',
                assigned: $assigned,
                used: $used,
            );

            $subject = $this->allocateDirectory(
                parent: $group,
                identity: 'subject:'.$item->subjectId,
                name: $segments['subject'],
                suffix: (string) $item->subjectId,
                assigned: $assigned,
                used: $used,
            );

            $task = $this->allocateDirectory(
                parent: $group.'/'.$subject,
                identity: 'task:'.$item->taskId,
                name: $segments['task'],
                suffix: (string) $item->taskId,
                assigned: $assigned,
                used: $used,
            );

            $student = $this->allocateDirectory(
                parent: $group.'/'.$subject.'/'.$task,
                identity: 'student:'.$submission->studentId,
                name: $segments['student'],
                suffix: (string) $submission->studentId,
                assigned: $assigned,
                used: $used,
            );

            $resolved[] = [
                'item' => $item,
                'directory' => implode('/', [
                    $group,
                    $subject,
                    $task,
                    $student,
                ]),
            ];
        }

        return $resolved;
    }

    /**
     * @param  array<string, array<string, string>>  $assigned
     * @param  array<string, array<string, true>>  $used
     */
    private function allocateDirectory(
        string $parent,
        string $identity,
        string $name,
        string $suffix,
        array &$assigned,
        array &$used,
    ): string {
        if (isset($assigned[$parent][$identity])) {
            return $assigned[$parent][$identity];
        }

        $candidate = $name;
        $index = 1;

        while (isset($used[$parent][mb_strtolower($candidate, 'UTF-8')])) {
            $candidate = sprintf(
                '%s [%s%s]',
                $name,
                $suffix,
                $index === 1 ? '' : '-'.$index,
            );

            $index++;
        }

        $assigned[$parent][$identity] = $candidate;
        $used[$parent][mb_strtolower($candidate, 'UTF-8')] = true;

        return $candidate;
    }
}
