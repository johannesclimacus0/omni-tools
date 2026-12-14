<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItem;

final class GenerateHomeworkPath
{
    public function execute(HomeworkExportItem $item, string $filename,
    ): string {
        return implode('/', [
            ...$this->directorySegments($item),
            $this->filename($filename),
        ]);
    }

    /** @return array{group: string, subject: string, task: string, student: string} */
    public function directorySegments(HomeworkExportItem $item): array
    {
        return [
            'group' => $this->sanitizeSegment($item->submission->groupName),
            'subject' => $this->sanitizeSegment($item->subjectName),
            'task' => $this->sanitizeSegment($item->title),
            'student' => $this->sanitizeSegment($item->submission->studentName),
        ];
    }

    public function filename(string $filename): string
    {
        return $this->sanitizeSegment($filename);
    }

    private function sanitizeSegment(string $segment): string
    {
        $segment = preg_replace(
            '~[\x00-\x1F\x7F<>:"/\\\\|?*]~u',
            '-',
            $segment,
        ) ?? '';

        $segment = trim($segment);
        $segment = rtrim($segment, ' .');

        if ($segment === '') {
            return 'unnamed';
        }

        if (preg_match(
            '~\A(?:CON|PRN|AUX|NUL|COM[1-9¹²³]|LPT[1-9¹²³])(?: *\.|$)~iu',
            $segment,
        ) === 1) {
            $segment = '_'.$segment;
        }

        return $segment;
    }
}
