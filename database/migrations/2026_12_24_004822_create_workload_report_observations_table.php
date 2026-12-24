<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workload_report_observations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('omni_account_id')->constrained('omni_accounts')->cascadeOnDelete();
            $table->date('report_month');
            $table->char('fingerprint', 64);
            $table->jsonb('report');
            $table->timestampTz('last_retrieved_at', precision: 6);
            $table->unique(['omni_account_id', 'report_month', 'fingerprint'], 'workload_report_observations_account_month_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workload_report_observations');
    }
};
