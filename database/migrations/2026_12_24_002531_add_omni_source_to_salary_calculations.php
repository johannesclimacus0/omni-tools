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
        Schema::table('salary_calculations', function (Blueprint $table): void {
            $table->bigInteger('source_omni_account_id')->nullable();
            $table->bigInteger('source_omni_external_id')->nullable();
            $table->index(['user_id', 'source_omni_account_id']);
        });

        DB::statement(
            'ALTER TABLE salary_calculations
            ADD CONSTRAINT salary_calculations_valid_omni_source
            CHECK (
                (source_omni_account_id IS NULL AND source_omni_external_id IS NULL)
                OR (
                    source_omni_account_id IS NOT NULL AND source_omni_account_id > 0
                    AND source_omni_external_id IS NOT NULL AND source_omni_external_id > 0
                )
            )',
        );
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE salary_calculations DROP CONSTRAINT salary_calculations_valid_omni_source');

        Schema::table('salary_calculations', function (Blueprint $table): void {
            $table->dropIndex(['user_id', 'source_omni_account_id']);
            $table->dropColumn(['source_omni_account_id', 'source_omni_external_id']);
        });
    }
};
