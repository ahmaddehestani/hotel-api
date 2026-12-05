<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

return new class extends Migration
{
    public function up(): void
    {
        $this->preflightLegacyData();

        Schema::table('rooms', function (Blueprint $table): void {
            if (! Schema::hasColumn('rooms', 'bed_count')) $table->unsignedSmallInteger('bed_count')->nullable();
            if (! Schema::hasColumn('rooms', 'is_active')) $table->boolean('is_active')->default(true);
            if (! Schema::hasColumn('rooms', 'sort_order')) $table->unsignedInteger('sort_order')->default(0);
            if (! Schema::hasColumn('rooms', 'first_priced_at')) $table->timestamp('first_priced_at')->nullable();
        });
        Schema::table('room_meal_plans', function (Blueprint $table): void {
            if (! Schema::hasColumn('room_meal_plans', 'meal_plan_type')) $table->string('meal_plan_type', 32)->nullable();
            if (! Schema::hasColumn('room_meal_plans', 'is_active')) $table->boolean('is_active')->default(true);
            if (! Schema::hasColumn('room_meal_plans', 'sort_order')) $table->unsignedInteger('sort_order')->default(0);
        });

        DB::transaction(function (): void {
            DB::table('rooms')->orderBy('id')->select('id')->chunk(500, function ($rooms): void {
                foreach ($rooms as $room) DB::table('rooms')->where('id', $room->id)->update(['sort_order' => $room->id]);
            });
            DB::table('room_meal_plans')->orderBy('id')->select('id', 'name')->chunk(500, function ($plans): void {
                $mapping = $this->legacyMealPlanMap();
                foreach ($plans as $plan) {
                    $type = $mapping[mb_strtolower(trim($plan->name))];
                    DB::table('room_meal_plans')->where('id', $plan->id)->update(['meal_plan_type' => $type, 'sort_order' => $plan->id]);
                }
            });
        });

        Schema::table('room_meal_plans', function (Blueprint $table): void {
            $table->string('meal_plan_type', 32)->nullable(false)->change();
            if (! Schema::hasIndex('room_meal_plans', ['room_id', 'meal_plan_type'], 'room_meal_plans_room_type_unique')) $table->unique(['room_id', 'meal_plan_type'], 'room_meal_plans_room_type_unique');
            if (! Schema::hasIndex('room_meal_plans', ['room_id', 'is_active', 'sort_order', 'id'], 'room_meal_plans_visibility_order_index')) $table->index(['room_id', 'is_active', 'sort_order', 'id'], 'room_meal_plans_visibility_order_index');
        });
        Schema::table('rooms', function (Blueprint $table): void {
            if (! Schema::hasIndex('rooms', ['hotel_id', 'name'], 'rooms_hotel_id_name_unique')) $table->unique(['hotel_id', 'name'], 'rooms_hotel_id_name_unique');
            if (Schema::hasIndex('rooms', ['hotel_id', 'name'], 'rooms_hotel_id_name_index')) $table->dropIndex('rooms_hotel_id_name_index');
            if (! Schema::hasIndex('rooms', ['hotel_id', 'is_active', 'sort_order', 'id'], 'rooms_visibility_order_index')) $table->index(['hotel_id', 'is_active', 'sort_order', 'id'], 'rooms_visibility_order_index');
            $table->dropForeign(['hotel_id']);
            $table->foreign('hotel_id')->references('id')->on('hotels')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('room_meal_plans', function (Blueprint $table): void {
            $table->dropIndex('room_meal_plans_visibility_order_index');
            $table->dropUnique('room_meal_plans_room_type_unique');
        });
        Schema::table('rooms', function (Blueprint $table): void {
            $table->dropIndex('rooms_visibility_order_index');
            $table->dropUnique('rooms_hotel_id_name_unique');
            $table->index(['hotel_id', 'name']);
            $table->dropForeign(['hotel_id']);
            $table->foreign('hotel_id')->references('id')->on('hotels')->cascadeOnDelete();
        });
        // New data-bearing columns are intentionally retained on rollback.
    }


    private function preflightLegacyData(): void
    {
        $duplicateRooms = DB::table('rooms')->select('hotel_id', 'name')->groupBy('hotel_id', 'name')->havingRaw('COUNT(*) > 1')->exists();
        if ($duplicateRooms) throw new RuntimeException('Phase 07 migration stopped: duplicate room names exist within a hotel; resolve without deleting data before retrying.');

        $mapping = $this->legacyMealPlanMap();
        $seen = [];
        $unknown = [];
        DB::table('room_meal_plans')->orderBy('id')->select('id', 'room_id', 'name')->chunk(500, function ($plans) use ($mapping, &$seen, &$unknown): void {
            foreach ($plans as $plan) {
                $key = mb_strtolower(trim($plan->name));
                if (! isset($mapping[$key])) { $unknown[] = $plan->id.':'.$plan->name; continue; }
                $unique = $plan->room_id.':'.$mapping[$key];
                if (isset($seen[$unique])) throw new RuntimeException('Phase 07 migration stopped: legacy meal plans map to duplicate types within a room; resolve without deleting data before retrying.');
                $seen[$unique] = true;
            }
        });
        if ($unknown !== []) throw new RuntimeException('Phase 07 migration stopped: unmapped legacy meal plan rows (id:name): '.implode(', ', $unknown));
    }

    private function legacyMealPlanMap(): array
    {
        return [
            'room_only' => 'room_only', 'room only' => 'room_only', 'no meal' => 'room_only', 'without meal' => 'room_only',
            'breakfast' => 'breakfast', 'bed and breakfast' => 'breakfast', 'bed & breakfast' => 'breakfast', 'b&b' => 'breakfast',
            'half_board' => 'half_board', 'half board' => 'half_board',
            'full_board' => 'full_board', 'full board' => 'full_board',
            'all_inclusive' => 'all_inclusive', 'all inclusive' => 'all_inclusive', 'all-inclusive' => 'all_inclusive',
            'بدون وعده' => 'room_only', 'صبحانه' => 'breakfast', 'نیم برد' => 'half_board', 'نیم‌برد' => 'half_board',
            'فول برد' => 'full_board', 'فول‌برد' => 'full_board', 'آل اینکلوسیو' => 'all_inclusive', 'آل‌اینکلوسیو' => 'all_inclusive',
        ];
    }
};
