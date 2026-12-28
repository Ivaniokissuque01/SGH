<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Normaliza 'rooms' e 'room_types':
     * - Cria 'features' e tabela associativa 'room_type_features' (substitui room_types.features em texto livre).
     * - Liga rooms.room_type_id -> room_types (restrictOnDelete).
     * - Remove rooms.capacity (a capacidade vive apenas em room_types.capacity).
     * - Substitui rooms.price_per_night por price_per_night_override (nullable).
     */
    public function up(): void
    {
        if (! Schema::hasTable('features')) {
            Schema::create('features', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->unique();
                $table->string('icon', 80)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('room_type_features')) {
            Schema::create('room_type_features', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();
                $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['room_type_id', 'feature_id']);
            });
        }

        // Migra quaisquer características textuais antigas para a tabela normalizada 'features'.
        if (Schema::hasColumn('room_types', 'features')) {
            $roomTypes = DB::table('room_types')->whereNotNull('features')->get();

            foreach ($roomTypes as $rt) {
                $parts = preg_split('/[,;\n]+/', (string) $rt->features) ?: [];

                foreach ($parts as $part) {
                    $name = trim($part);
                    if ($name === '') {
                        continue;
                    }

                    $featureId = DB::table('features')->where('name', $name)->value('id');
                    if ($featureId === null) {
                        $featureId = DB::table('features')->insertGetId([
                            'name' => $name,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('room_type_features')->insertOrIgnore([
                        'room_type_id' => $rt->id,
                        'feature_id' => $featureId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            Schema::table('room_types', function (Blueprint $table): void {
                $table->dropColumn('features');
            });
        }

        Schema::table('rooms', function (Blueprint $table): void {
            if (! Schema::hasColumn('rooms', 'room_type_id')) {
                $table->unsignedBigInteger('room_type_id')->nullable()->after('id');
            }
            if (! Schema::hasColumn('rooms', 'price_per_night_override')) {
                $table->decimal('price_per_night_override', 12, 2)->nullable()->after('floor');
            }
        });

        if (Schema::hasColumn('rooms', 'room_type') && DB::table('rooms')->exists()) {
            $rooms = DB::table('rooms')->get();

            foreach ($rooms as $room) {
                $roomTypeId = DB::table('room_types')
                    ->where('name', $room->room_type)
                    ->value('id');

                if ($roomTypeId === null) {
                    $roomTypeId = DB::table('room_types')->insertGetId([
                        'name' => $room->room_type,
                        'capacity' => $room->capacity ?? 1,
                        'price_per_night' => $room->price_per_night ?? 0,
                        'status' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('rooms')->where('id', $room->id)->update([
                    'room_type_id' => $roomTypeId,
                    'price_per_night_override' => $room->price_per_night ?? null,
                ]);
            }
        }

        Schema::table('rooms', function (Blueprint $table): void {
            foreach (['room_type', 'price_per_night', 'capacity'] as $col) {
                if (Schema::hasColumn('rooms', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('rooms', function (Blueprint $table): void {
            $table->unsignedBigInteger('room_type_id')->nullable(false)->change();
            $table->foreign('room_type_id')->references('id')->on('room_types')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table): void {
            $table->string('room_type', 100)->default('Standard')->after('room_number');
            $table->unsignedTinyInteger('capacity')->default(1)->after('floor');
            $table->decimal('price_per_night', 12, 2)->default(0)->after('capacity');
            $table->dropForeign(['room_type_id']);
            $table->dropColumn(['room_type_id', 'price_per_night_override']);
        });

        Schema::table('room_types', function (Blueprint $table): void {
            $table->text('features')->nullable()->after('price_per_night');
        });

        Schema::dropIfExists('room_type_features');
        Schema::dropIfExists('features');
    }
};
