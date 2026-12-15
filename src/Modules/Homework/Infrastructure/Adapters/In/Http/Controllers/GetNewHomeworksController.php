<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use RuntimeException;

final readonly class GetNewHomeworksController
{
    public function __construct(
        private GetNewHomeworks $getNewHomeworks,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = $request->session()->get('omni.session_id');

        if (! is_string($sessionId) || $sessionId === '') {
            return response()->json([
                'message' => 'Omni connection required.',
            ], 401);
        }

        try {
            $homeworks = $this->getNewHomeworks->execute(
                $sessionId,
            );
        } catch (ConnectionException|RuntimeException) {
            return response()->json([
                'message' => 'Failed to retrieve new homeworks.',
            ], 502);
        }

        return response()->json(array_map(
            static fn (NewHomeworkDTO $homework): array => [
                'taskId' => $homework->taskId,
                'subjectId' => $homework->subjectId,
                'subjectName' => $homework->subjectName,
                'title' => $homework->title,
                'issuedAt' => $homework->issuedAt,
                'submissionId' => $homework->submission->id,
                'studentId' => $homework->submission->studentId,
                'studentName' => $homework->submission->studentName,
                'groupName' => $homework->submission->groupName,
                'submittedAt' => $homework->submission->submittedAt,
                'mark' => $homework->submission->mark,
                'answerText' => $homework->submission->answerText,
                'hasFile' => $homework->submission->hasFile(),
            ],
            $homeworks,
        ))->header('Cache-Control', 'private, no-store');
    }
}
