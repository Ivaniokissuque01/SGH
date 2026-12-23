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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('client_code', 10)->nullable();
            $table->unique('client_code', 'clients_client_code_unique');
        });

        DB::table('clients')
            ->select('id')
            ->whereNull('client_code')
            ->chunkById(100, function ($clients): void {
                foreach ($clients as $client) {
                    do {
                        $clientCode = 'CLI-'.strtoupper(bin2hex(random_bytes(3)));
                    } while (DB::table('clients')->where('client_code', $clientCode)->exists());

                    DB::table('clients')
                        ->where('id', $client->id)
                        ->update(['client_code' => $clientCode]);
                }
            });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('client_code', 10)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique('clients_client_code_unique');
            $table->dropColumn('client_code');
        });
    }
};
