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
        $columns = collect(Schema::getColumns('rooms'))->keyBy('name');

        Schema::table('rooms', function (Blueprint $table) use ($columns): void {
            if ($columns->has('room_type') && ! $columns['room_type']['nullable']) {
                $table->string('room_type', 100)->nullable()->change();
            }

            if ($columns->has('capacity') && ! $columns['capacity']['nullable']) {
                $table->unsignedTinyInteger('capacity')->nullable()->change();
            }

            if ($columns->has('price_per_night') && ! $columns['price_per_night']['nullable']) {
                $table->decimal('price_per_night', 12, 2)->nullable()->change();
            }

            if (! $columns->has('room_type_id')) {
                $table->foreignId('room_type_id')->nullable();
            }
        });

        if ($columns->has('room_type')) {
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

        $roomTypeForeignKey = collect(Schema::getForeignKeys('rooms'))
            ->first(fn (array $foreignKey): bool => $foreignKey['columns'] === ['room_type_id']);

        if ($roomTypeForeignKey !== null && $roomTypeForeignKey['foreign_table'] !== 'room_types') {
            throw new RuntimeException('The rooms.room_type_id foreign key must reference room_types.id.');
        }

        if ($roomTypeForeignKey === null) {
            $hasOrphanedRoomTypeIds = DB::table('rooms')
                ->whereNotNull('room_type_id')
                ->whereNotIn('room_type_id', DB::table('room_types')->select('id'))
                ->exists();

            if ($hasOrphanedRoomTypeIds) {
                throw new RuntimeException(
                    'Cannot add the room type foreign key while rooms reference missing room types.',
                );
            }

            Schema::table('rooms', function (Blueprint $table): void {
                $table->foreign('room_type_id')
                    ->references('id')
                    ->on('room_types')
                    ->restrictOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException(
            'This migration repairs room type relationships and backfills existing rooms; use a forward migration to undo it safely.',
        );
    }
};
