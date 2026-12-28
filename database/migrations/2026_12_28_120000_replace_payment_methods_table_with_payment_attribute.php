<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Substitui a tabela payment_methods pelo atributo payment_method directamente em payments.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('payments', 'payment_method')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->string('payment_method', 50)->default('cash')->after('invoice_id');
            });
        }

        if (Schema::hasColumn('payments', 'payment_method_id') && Schema::hasTable('payment_methods')) {
            $methodsById = DB::table('payment_methods')->pluck('code', 'id');

            DB::table('payments')->select(['id', 'payment_method_id'])->orderBy('id')->chunk(100, function ($rows) use ($methodsById): void {
                foreach ($rows as $row) {
                    $code = $methodsById->get($row->payment_method_id);
                    $normalized = match ($code) {
                        'cash', 'tpa', 'multicaixa_express', 'bank_transfer' => $code,
                        default => 'cash',
                    };

                    DB::table('payments')
                        ->where('id', $row->id)
                        ->update(['payment_method' => $normalized]);
                }
            });
        }

        if (Schema::hasColumn('payments', 'payment_method_id')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('payment_method_id');
            });
        }

        Schema::dropIfExists('payment_methods');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('payment_methods')) {
            Schema::create('payment_methods', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->unique();
                $table->string('code', 50)->nullable()->unique();
                $table->boolean('requires_reference')->default(false);
                $table->boolean('active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('payments', 'payment_method_id')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->foreignId('payment_method_id')->nullable()->after('invoice_id')->constrained('payment_methods')->restrictOnDelete();
            });
        }

        if (Schema::hasColumn('payments', 'payment_method')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->dropColumn('payment_method');
            });
        }
    }
};
