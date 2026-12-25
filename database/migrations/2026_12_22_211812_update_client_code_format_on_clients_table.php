<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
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
            $table->string('client_code', 13)->change();
        });

        DB::table('clients')
            ->select(['id', 'client_code', 'created_at'])
            ->orderBy('id')
            ->chunkById(100, function ($clients): void {
                foreach ($clients as $client) {
                    if (preg_match('/^CLI-([A-F0-9]{6})$/', $client->client_code, $matches) !== 1) {
                        continue;
                    }

                    $yearSuffix = Carbon::parse($client->created_at)->format('y');

                    DB::table('clients')
                        ->where('id', $client->id)
                        ->update(['client_code' => "CLI-{$matches[1]}-{$yearSuffix}"]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $legacyCodes = [];

        DB::table('clients')
            ->select(['id', 'client_code'])
            ->orderBy('id')
            ->chunkById(100, function ($clients) use (&$legacyCodes): void {
                foreach ($clients as $client) {
                    if (preg_match('/^CLI-([A-F0-9]{6})-\d{2}$/', $client->client_code, $matches) !== 1) {
                        throw new RuntimeException('Cannot revert an unrecognized client code format.');
                    }

                    $legacyCode = "CLI-{$matches[1]}";

                    if (isset($legacyCodes[$legacyCode])) {
                        throw new RuntimeException('Cannot revert client codes because the legacy format would not be unique.');
                    }

                    $legacyCodes[$legacyCode] = true;
                }
            });

        DB::table('clients')
            ->select(['id', 'client_code'])
            ->orderBy('id')
            ->chunkById(100, function ($clients): void {
                foreach ($clients as $client) {
                    $legacyCode = substr($client->client_code, 0, 10);

                    DB::table('clients')
                        ->where('id', $client->id)
                        ->update(['client_code' => $legacyCode]);
                }
            });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('client_code', 10)->change();
        });
    }
};
