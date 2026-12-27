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
        Schema::create('task_runs', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('type', 100);
            $table->jsonb('payload');
            $table->string('status')->default('pending');
            $table->integer('attempts')->default(0);
            $table->integer('max_attempts')->default(3);
            $table->timestampTz('created_at', 6)->useCurrent();
            $table->timestampTz('started_at', 6)->nullable();
            $table->timestampTz('finished_at', 6)->nullable();
            $table->timestampTz('attempt_expires_at', 6)->nullable();
            $table->timestampTz('next_attempt_at', 6)->nullable();
            $table->text('error_code')->nullable();
            $table->text('error_message')->nullable();

            $table->index(['user_id', 'created_at']);
            $table->index(['status', 'created_at']);
            $table->index(['status', 'next_attempt_at']);
            $table->index(['status', 'attempt_expires_at']);
        });

        DB::statement('ALTER TABLE task_runs ADD CONSTRAINT task_runs_attempts_check
            CHECK (max_attempts > 0 AND attempts BETWEEN 0 AND max_attempts)');
    }

    public function down(): void
    {
        Schema::dropIfExists('task_runs');
    }
};
