<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Actions;

use OmniTools\Modules\Homework\Application\DTO\HomeworkExportItemDTO;

final class GenerateHomeworkAnswerAction
{
    public function execute(HomeworkExportItemDTO $item): string
    {
        $submission = $item->submission;

        return sprintf(
            "Студент: %s\nГруппа: %s\nДисциплина: %s\nТема: %s\nДата выдачи: %s\nДата сдачи: %s\n\nОтвет:\n%s\n",
            $submission->studentName,
            $submission->groupName,
            $item->subjectName,
            $item->title,
            $item->issuedAt,
            $submission->submittedAt ?? 'Не указана',
            $submission->hasText()
                ? $submission->answerText
                : 'Текстовый ответ отсутствует.',
        );
    }
}
