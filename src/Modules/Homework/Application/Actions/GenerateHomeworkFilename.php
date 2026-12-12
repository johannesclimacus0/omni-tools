<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\DownloadedFile;
use OmniTools\Modules\Homework\Application\DTO\HomeworkSubmission;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTask;

final class GenerateHomeworkFilename
{
    public function execute(
        HomeworkTask $task,
        HomeworkSubmission $submission,
        DownloadedFile $file,
    ): string {
        $filename = sprintf(
            '%s_%s_%s',
            $this->formatStudentName($submission->studentName),
            $submission->groupName,
            $task->date,
        );

        $filename = $this->sanitize($filename);

        $extension = pathinfo($file->filename, PATHINFO_EXTENSION);

        if (preg_match('/\A[A-Za-z0-9]{1,12}\z/', $extension) !== 1) {
            return $filename;
        }

        return $filename.'.'.$extension;
    }

    private function formatStudentName(string $fullName): string
    {
        $parts = preg_split('/\s+/u', trim($fullName), 2);

        if ($parts === false || ($parts[0] ?? '') === '') {
            return 'Unknown';
        }

        $surname = $parts[0];
        $name = $parts[1] ?? '';

        if ($name === '') {
            return $surname;
        }

        return $surname.'_'.mb_substr($name, 0, 1, 'UTF-8').'.';
    }

    private function sanitize(string $filename): string
    {
        $filename = preg_replace(
            '~[\x00-\x1F\x7F<>:"/\\\\|?*]~',
            '-',
            $filename,
        ) ?? '';

        $filename = trim($filename, ' .');

        return $filename !== '' ? $filename : 'homework';
    }
}
