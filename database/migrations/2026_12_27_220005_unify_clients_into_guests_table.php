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
        Schema::table('guests', function (Blueprint $table): void {
            $table->string('guest_code', 20)->nullable()->unique()->after('id');
            $table->string('type', 20)->default('individual')->after('guest_code');
            $table->string('company_name')->nullable()->after('name');
            $table->string('tax_id', 50)->nullable()->after('company_name');
            $table->string('address')->nullable()->after('nationality');
            $table->string('status', 20)->default('active')->after('address');
            $table->text('notes')->nullable()->after('status');

            $table->string('document_type', 50)->nullable()->change();
            $table->string('document_number', 100)->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->date('birth_date')->nullable()->change();
            $table->string('nationality', 100)->nullable()->change();
        });

        if (Schema::hasTable('clients')) {
            $clients = DB::table('clients')->get();

            foreach ($clients as $client) {
                $exists = DB::table('guests')->where('email', $client->email)->exists();

                if (! $exists) {
                    $guestId = DB::table('guests')->insertGetId([
                        'type' => 'individual',
                        'name' => $client->name,
                        'phone' => $client->phone ?? '',
                        'email' => $client->email,
                        'status' => $client->status ?? 'active',
                        'created_at' => $client->created_at ?? now(),
                        'updated_at' => $client->updated_at ?? now(),
                    ]);

                    DB::table('guests')->where('id', $guestId)->update([
                        'guest_code' => sprintf('HSP-%04d', $guestId),
                    ]);
                }
            }

            Schema::dropIfExists('clients');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('clients', function (Blueprint $table): void {
            $table->id();
            $table->string('client_code', 13)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('guests', function (Blueprint $table): void {
            $table->dropUnique(['guest_code']);
            $table->dropColumn([
                'guest_code',
                'type',
                'company_name',
                'tax_id',
                'address',
                'status',
                'notes',
            ]);
        });
    }
};
