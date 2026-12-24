<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('omni_homework_tasks', function (Blueprint $table): void {
            $table->foreignId('omni_account_id')->constrained('omni_accounts')->cascadeOnDelete();
            $table->bigInteger('external_task_id');
            $table->bigInteger('external_subject_id');
            $table->bigInteger('external_group_id')->nullable();
            $table->text('title');
            $table->date('issued_on');
            $table->timestampTz('last_retrieved_at', precision: 6);
            $table->primary(['omni_account_id', 'external_task_id'], 'omni_homework_tasks_pk');
            $table->index(['omni_account_id', 'external_group_id', 'external_subject_id', 'issued_on'], 'omni_homework_tasks_context_index');
        });

        Schema::create('omni_homework_submissions', function (Blueprint $table): void {
            $table->foreignId('omni_account_id');
            $table->bigInteger('external_task_id');
            $table->bigInteger('external_submission_id');
            $table->timestampTz('submitted_at')->nullable();
            $table->timestampTz('last_retrieved_at', precision: 6);
            $table->primary(['omni_account_id', 'external_task_id', 'external_submission_id'], 'omni_homework_submissions_pk');
            $table->foreign(['omni_account_id', 'external_task_id'], 'omni_homework_submissions_task_fk')
                ->references(['omni_account_id', 'external_task_id'])
                ->on('omni_homework_tasks')
                ->cascadeOnDelete();
        });

        DB::statement(
            'ALTER TABLE omni_homework_tasks
            ADD CONSTRAINT omni_homework_task_ids_positive
            CHECK (
                external_task_id > 0
                AND external_subject_id > 0
                AND (external_group_id IS NULL OR external_group_id > 0)
            )',
        );

        DB::statement(
            'ALTER TABLE omni_homework_submissions
            ADD CONSTRAINT omni_homework_submission_id_positive
            CHECK (external_submission_id > 0)',
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('omni_homework_submissions');
        Schema::dropIfExists('omni_homework_tasks');
    }
};
