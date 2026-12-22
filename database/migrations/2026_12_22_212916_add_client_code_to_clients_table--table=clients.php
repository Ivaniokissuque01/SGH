<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('clients', 'client_code')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('client_code', 13)->nullable()->unique('clients_client_code_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The client_code column is owned by the earlier client-code migration.
    }
};
