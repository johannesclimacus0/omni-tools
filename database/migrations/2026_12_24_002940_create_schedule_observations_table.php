<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_observations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('omni_account_id')->constrained('omni_accounts')->cascadeOnDelete();
            $table->date('lesson_date');
            $table->char('fingerprint', 64);
            $table->bigInteger('lesson_number');
            $table->smallInteger('weekday');
            $table->jsonb('groups');
            $table->text('classroom');
            $table->text('subject');
            $table->text('starts_at');
            $table->text('ends_at');
            $table->text('type');
            $table->timestampTz('last_retrieved_at', precision: 6);
            $table->unique(['omni_account_id', 'lesson_date', 'fingerprint'], 'schedule_observations_account_lesson_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_observations');
    }
};
