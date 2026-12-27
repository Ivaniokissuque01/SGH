<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria as tabelas de reservas, quartos da reserva, acompanhantes e estadias.
     * - reservations.guest_id é a ÚNICA fonte de verdade do titular/pagador (sem is_primary duplicado).
     * - reservation_guests guarda acompanhantes com unique(reservation_id, guest_id) contra repetições.
     * - stays tem unique(reservation_room_id), impedindo dois check-ins no mesmo quarto reservado.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table): void {
            $table->id();
            $table->string('reservation_code', 25)->nullable()->unique();
            $table->foreignId('guest_id')->constrained('guests')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('status', 30)->default('pending');
            $table->string('source', 30)->default('reception');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['check_in_date', 'check_out_date']);
            $table->index('status');
        });

        Schema::create('reservation_rooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedTinyInteger('adults')->default(1);
            $table->unsignedTinyInteger('children')->default(0);
            $table->decimal('nightly_rate', 12, 2);
            $table->decimal('subtotal_amount', 12, 2);
            $table->string('status', 30)->default('pending');
            $table->timestamps();

            $table->index(['room_id', 'status', 'check_in_date', 'check_out_date'], 'reservation_rooms_availability_idx');
        });

        Schema::create('reservation_guests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('reservation_room_id')->nullable()->constrained('reservation_rooms')->nullOnDelete();
            $table->foreignId('guest_id')->constrained('guests')->restrictOnDelete();
            $table->timestamps();

            // Impede que o mesmo hóspede seja associado mais de uma vez à mesma reserva.
            $table->unique(['reservation_id', 'guest_id']);
        });

        Schema::create('stays', function (Blueprint $table): void {
            $table->id();
            // UNIQUE garante no máximo 1 check-in por quarto reservado.
            $table->foreignId('reservation_room_id')->unique()->constrained('reservation_rooms')->cascadeOnDelete();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('checked_out_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('actual_check_in');
            $table->timestamp('actual_check_out')->nullable();
            $table->string('key_card_code', 50)->nullable();
            $table->text('check_in_notes')->nullable();
            $table->text('check_out_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stays');
        Schema::dropIfExists('reservation_guests');
        Schema::dropIfExists('reservation_rooms');
        Schema::dropIfExists('reservations');
    }
};
