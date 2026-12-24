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
        Schema::create('omni_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->bigInteger('external_id')->unique();
            $table->string('full_name');

            $table->timestamps();

            $table->index('user_id');
        });

        DB::statement(
            'ALTER TABLE omni_accounts
            ADD CONSTRAINT omni_accounts_external_id_positive
            CHECK (external_id > 0)',
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('omni_accounts');
    }
};
