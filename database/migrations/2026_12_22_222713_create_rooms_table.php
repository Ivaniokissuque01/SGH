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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_code', 20)->nullable()->unique();
            $table->string('room_number', 50)->unique();
            $table->string('room_type', 100);
            $table->unsignedSmallInteger('floor');
            $table->unsignedTinyInteger('capacity');
            $table->decimal('price_per_night', 12, 2);
            $table->string('status', 30)->default('Disponível');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
