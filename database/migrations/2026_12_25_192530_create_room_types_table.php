<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('room_types')) {
            return;
        }

        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('capacity');
            $table->decimal('price_per_night', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Preserva a tabela criada pela migração 2026_12_23_100115_create_room_types_table.
    }
};
