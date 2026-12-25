<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('room_type', 100)->nullable()->change();
            $table->unsignedTinyInteger('capacity')->nullable()->change();
            $table->decimal('price_per_night', 12, 2)->nullable()->change();
            $table->foreignId('room_type_id')
                ->nullable()
                ->constrained('room_types')
                ->restrictOnDelete();
        });

        $roomTypeIds = DB::table('room_types')
            ->get(['id', 'name'])
            ->mapWithKeys(fn (object $roomType): array => [Str::lower($roomType->name) => $roomType->id])
            ->all();

        DB::table('rooms')
            ->whereNull('room_type_id')
            ->select(['id', 'room_type'])
            ->orderBy('id')
            ->chunkById(100, function ($rooms) use ($roomTypeIds): void {
                foreach ($rooms as $room) {
                    $legacyType = $room->room_type === null ? null : Str::lower($room->room_type);
                    $roomTypeId = $legacyType === null ? null : ($roomTypeIds[$legacyType] ?? null);

                    if ($roomTypeId !== null) {
                        DB::table('rooms')
                            ->where('id', $room->id)
                            ->whereNull('room_type_id')
                            ->update(['room_type_id' => $roomTypeId]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('rooms')->whereNotNull('room_type_id')->exists()) {
            throw new RuntimeException(
                'Cannot remove room type relationships while rooms are still associated with room types.',
            );
        }

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_type_id');
        });
    }
};
