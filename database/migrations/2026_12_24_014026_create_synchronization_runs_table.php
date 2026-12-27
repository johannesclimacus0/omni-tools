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
        Schema::create('synchronization_runs', function (Blueprint $table) {
            $table->idч();
            $table->foreignId('omni_account_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('status');
            $table->string('trigger');
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('finished_at')->nullable();
            $table->string('error_code')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->integer('attempts')->default(0);
            $table->integer('max_attempts')->default(3);
            $table->jsonb('parameters')->nullable();

            $table->index(['omni_account_id', 'created_at']);
            $table->index(['omni_account_id', 'type', 'status']);
            $table->index(['status', 'created_at']);
        });

        DB::statement(
            'ALTER TABLE synchronization_runs
            ADD CONSTRAINT synchronization_runs_attempts_check
            CHECK ( attempts >= 0 )',
        );

        DB::statement(
            'ALTER TABLE synchronization_runs
            ADD CONSTRAINT synchronization_runs_max_attempts_check
            CHECK ( max_attempts > 0 )',
        );

        DB::statement(
            'ALTER TABLE synchronization_runs
            ADD CONSTRAINT synchronization_runs_attempts_limit_check
            CHECK ( max_attempts >= attempts )',
        );

        DB::statement(
            'ALTER TABLE synchronization_runs
            ADD CONSTRAINT synchronization_runs_time_order_check
            CHECK ( finished_at >= started_at )',
        );
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('synchronization_runs');
    }
};
