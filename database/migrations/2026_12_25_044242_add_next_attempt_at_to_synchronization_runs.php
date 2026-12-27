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
        Schema::table('synchronization_runs', static function (Blueprint $table): void {
            $table->timestampTz('next_attempt_at', 6)->nullable();
        });

        DB::table('synchronization_runs')
            ->where('status', 'retrying')
            ->update(['next_attempt_at' => DB::raw('CURRENT_TIMESTAMP')]);
    }

    public function down(): void
    {
        Schema::table('synchronization_runs', static function (Blueprint $table): void {
            $table->dropColumn('next_attempt_at');
        });
    }
};
