<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

return new class extends Migration
{
    private const MEAL_PLAN_TYPES = ['room_only', 'breakfast', 'half_board', 'full_board', 'all_inclusive'];

    public function up(): void
    {
        // MySQL DDL implicitly commits. Validate every known data conflict before the first ALTER.
        $this->preflightLegacyData();

        $roomsHadSortOrder = Schema::hasColumn('rooms', 'sort_order');
        $plansHadSortOrder = Schema::hasColumn('room_meal_plans', 'sort_order');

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

        // Only populate a newly-added order column. If DDL succeeded but this transaction did not,
        // a retry leaves the default zero values intact (stable API ordering still breaks ties by id).
        // Existing order columns and any already-populated values are never rewritten.
        DB::transaction(function () use ($roomsHadSortOrder, $plansHadSortOrder): void {
            if (! $roomsHadSortOrder) {
                $position = 0;
                DB::table('rooms')->select('id')->orderBy('id')->chunkById(500, function ($rooms) use (&$position): void {
                    foreach ($rooms as $room) {
                        DB::table('rooms')->where('id', $room->id)->where('sort_order', 0)
                            ->update(['sort_order' => ++$position]);
                    }
                });
            }

            if (! $plansHadSortOrder) {
                $position = 0;
                DB::table('room_meal_plans')->select('id')->orderBy('id')->chunkById(500, function ($plans) use (&$position): void {
                    foreach ($plans as $plan) {
                        DB::table('room_meal_plans')->where('id', $plan->id)->where('sort_order', 0)
                            ->update(['sort_order' => ++$position]);
                    }
                });
            }

            $mapping = $this->legacyMealPlanMap();
            DB::table('room_meal_plans')->select('id', 'name')->whereNull('meal_plan_type')->orderBy('id')
                ->chunkById(500, function ($plans) use ($mapping): void {
                    foreach ($plans as $plan) {
                        $type = $mapping[mb_strtolower(trim($plan->name))];
                        DB::table('room_meal_plans')->where('id', $plan->id)->whereNull('meal_plan_type')
                            ->update(['meal_plan_type' => $type]);
                    }
                });
        });

        // Make the backfilled column required only after every row has a recognized type.
        if ($this->columnIsNullable('room_meal_plans', 'meal_plan_type')) {
            Schema::table('room_meal_plans', function (Blueprint $table): void {
                $table->string('meal_plan_type', 32)->nullable(false)->change();
            });
        }

        $this->ensureIndex('room_meal_plans', ['room_id', 'meal_plan_type'], 'room_meal_plans_room_type_unique', true);
        $this->ensureIndex('room_meal_plans', ['room_id', 'is_active', 'sort_order', 'id'], 'room_meal_plans_visibility_order_index');
        $this->ensureIndex('rooms', ['hotel_id', 'name'], 'rooms_hotel_id_name_unique', true);

        if (Schema::hasIndex('rooms', 'rooms_hotel_id_name_index')) {
            Schema::table('rooms', fn (Blueprint $table) => $table->dropIndex('rooms_hotel_id_name_index'));
        }
        $this->ensureIndex('rooms', ['hotel_id', 'is_active', 'sort_order', 'id'], 'rooms_visibility_order_index');

        $this->ensureHotelForeignKey('restrict');
    }

    public function down(): void
    {
        $this->dropIndexIfPresent('room_meal_plans', 'room_meal_plans_visibility_order_index');
        $this->dropIndexIfPresent('room_meal_plans', 'room_meal_plans_room_type_unique');
        $this->dropIndexIfPresent('rooms', 'rooms_visibility_order_index');
        $this->dropIndexIfPresent('rooms', 'rooms_hotel_id_name_unique');

        $this->ensureHotelForeignKey('cascade');
        $this->ensureIndex('rooms', ['hotel_id', 'name'], 'rooms_hotel_id_name_index');

        // Data-bearing columns are deliberately retained on rollback; their values are not lost.
    }

    private function preflightLegacyData(): void
    {
        $duplicateRooms = DB::table('rooms')->select('hotel_id', 'name')->groupBy('hotel_id', 'name')
            ->havingRaw('COUNT(*) > 1')->exists();
        if ($duplicateRooms) {
            throw new RuntimeException('Phase 07 migration stopped: duplicate room names exist within a hotel; resolve without deleting data before retrying.');
        }

        $hasMealPlanType = Schema::hasColumn('room_meal_plans', 'meal_plan_type');
        $columns = ['id', 'room_id', 'name'];
        if ($hasMealPlanType) $columns[] = 'meal_plan_type';

        $mapping = $this->legacyMealPlanMap();
        $seen = [];
        $unknown = [];
        DB::table('room_meal_plans')->select($columns)->orderBy('id')->chunkById(500, function ($plans) use ($hasMealPlanType, $mapping, &$seen, &$unknown): void {
            foreach ($plans as $plan) {
                $storedType = $hasMealPlanType ? $plan->meal_plan_type : null;
                $type = $storedType !== null
                    ? (string) $storedType
                    : ($mapping[mb_strtolower(trim($plan->name))] ?? null);
                if (! in_array($type, self::MEAL_PLAN_TYPES, true)) {
                    $unknown[] = $plan->id.':'.$plan->name;
                    continue;
                }

                $unique = $plan->room_id.':'.$type;
                if (isset($seen[$unique])) {
                    throw new RuntimeException('Phase 07 migration stopped: legacy meal plans map to duplicate types within a room; resolve without deleting data before retrying.');
                }
                $seen[$unique] = true;
            }
        });

        if ($unknown !== []) {
            throw new RuntimeException('Phase 07 migration stopped: unmapped legacy meal plan rows (id:name): '.implode(', ', $unknown));
        }
    }

    private function ensureIndex(string $tableName, array $columns, string $name, bool $unique = false): void
    {
        $type = $unique ? 'unique' : null;
        if (Schema::hasIndex($tableName, $columns, $type)) return;

        // A non-unique or differently named index must not hide a missing required unique index.
        Schema::table($tableName, function (Blueprint $table) use ($columns, $name, $unique): void {
            $unique ? $table->unique($columns, $name) : $table->index($columns, $name);
        });
    }

    private function dropIndexIfPresent(string $tableName, string $name): void
    {
        if (Schema::hasIndex($tableName, $name)) {
            Schema::table($tableName, fn (Blueprint $table) => $table->dropIndex($name));
        }
    }

    private function ensureHotelForeignKey(string $deleteAction): void
    {
        $keys = array_values(array_filter(Schema::getForeignKeys('rooms'), static fn (array $key): bool =>
            $key['columns'] === ['hotel_id'] && $key['foreign_table'] === 'hotels' && $key['foreign_columns'] === ['id']
        ));

        foreach ($keys as $key) {
            $action = strtolower((string) $key['on_delete']);
            $matches = $deleteAction === 'cascade'
                ? $action === 'cascade'
                : in_array($action, ['restrict', 'no action'], true);
            if ($matches && count($keys) === 1) return;
        }

        foreach ($keys as $key) {
            Schema::table('rooms', fn (Blueprint $table) => $table->dropForeign($key['name'] ?? ['hotel_id']));
        }

        Schema::table('rooms', function (Blueprint $table) use ($deleteAction): void {
            $foreign = $table->foreign('hotel_id')->references('id')->on('hotels');
            $deleteAction === 'cascade' ? $foreign->cascadeOnDelete() : $foreign->restrictOnDelete();
        });
    }

    private function columnIsNullable(string $tableName, string $columnName): bool
    {
        foreach (Schema::getColumns($tableName) as $column) {
            if ($column['name'] === $columnName) return (bool) $column['nullable'];
        }

        throw new RuntimeException("Expected {$tableName}.{$columnName} column was not created.");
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
