<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('synchronization_runs', static function (Blueprint $table): void {
            $table->timestampTz('attempt_expires_at', 6)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('synchronization_runs', static function (Blueprint $table): void {
            $table->dropColumn('attempt_expires_at');
        });
    }
};
