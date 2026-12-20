<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('mode', 32);
            $table->smallInteger('year');
            $table->smallInteger('month');
            $table->integer('lesson_count');
            $table->bigInteger('duration_seconds');
            $table->timestampTz('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'year', 'month']);
        });

        Schema::create('salary_calculation_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salary_calculation_id')->constrained('salary_calculations')->cascadeOnDelete();
            $table->integer('position');
            $table->bigInteger('source_payment_rate_id')->nullable();
            $table->date('rate_effective_from')->nullable();
            $table->bigInteger('rate_amount');
            $table->string('currency', 3);
            $table->bigInteger('rate_unit_seconds');
            $table->integer('lesson_count');
            $table->bigInteger('duration_seconds');
            $table->bigInteger('salary_amount');

            $table->unique(['salary_calculation_id', 'position']);
        });

        DB::statement(
            "ALTER TABLE salary_calculations
            ADD CONSTRAINT salary_calculations_valid_values
            CHECK (
                mode IN ('manual', 'historical')
                AND year BETWEEN 1 AND 9999
                AND month BETWEEN 1 AND 12
                AND lesson_count >= 0
                AND duration_seconds >= 0
            )",
        );

        DB::statement(
            'ALTER TABLE salary_calculation_periods
            ADD CONSTRAINT salary_calculation_periods_valid_values
            CHECK (
                position >= 0
                AND rate_amount >= 0
                AND rate_unit_seconds > 0
                AND lesson_count >= 0
                AND duration_seconds >= 0
                AND salary_amount >= 0
                AND (
                    (
                        source_payment_rate_id IS NULL
                        AND rate_effective_from IS NULL
                    )
                    OR (
                        source_payment_rate_id IS NOT NULL
                        AND source_payment_rate_id > 0
                        AND rate_effective_from IS NOT NULL
                    )
                )
            )',
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_calculation_periods');
        Schema::dropIfExists('salary_calculations');
    }
};
