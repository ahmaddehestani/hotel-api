<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use RuntimeException;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('room_meal_plans', 'base_price')) {
            Schema::table('room_meal_plans', function (Blueprint $table): void {
                $table->unsignedBigInteger('base_price')->nullable();
            });
        }

        if (! Schema::hasColumn('room_meal_plans', 'first_priced_at')) {
            Schema::table('room_meal_plans', function (Blueprint $table): void {
                $table->timestamp('first_priced_at')->nullable();
            });
        }

        if (! Schema::hasTable('room_daily_prices')) {
            Schema::create('room_daily_prices', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('room_meal_plan_id')->constrained('room_meal_plans')->restrictOnDelete();
                $table->date('date');
                $table->unsignedBigInteger('original_price');
                $table->unsignedBigInteger('final_price');
                $table->unsignedBigInteger('extra_person_price')->nullable();
                $table->timestamps();
                $table->unique(['room_meal_plan_id', 'date'], 'room_daily_prices_plan_date_unique');
                $table->index(['date', 'room_meal_plan_id'], 'room_daily_prices_date_plan_index');
            });
        }

        if (! Schema::hasTable('hotel_child_age_ranges')) {
            Schema::create('hotel_child_age_ranges', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('hotel_id')->constrained()->restrictOnDelete();
                $table->unsignedSmallInteger('min_age');
                $table->unsignedSmallInteger('max_age');
                $table->timestamps();
                $table->unique(['hotel_id', 'min_age', 'max_age'], 'hotel_child_age_ranges_span_unique');
            });
        }

        if (! Schema::hasTable('room_daily_child_prices')) {
            Schema::create('room_daily_child_prices', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('room_daily_price_id')->constrained('room_daily_prices')->cascadeOnDelete();
                $table->foreignId('age_range_id')->nullable()->constrained('hotel_child_age_ranges')->nullOnDelete();
                $table->unsignedSmallInteger('min_age');
                $table->unsignedSmallInteger('max_age');
                $table->unsignedBigInteger('price');
                $table->timestamps();
                $table->unique(['room_daily_price_id', 'min_age', 'max_age'], 'room_daily_child_price_span_unique');
                $table->index(['age_range_id'], 'room_daily_child_prices_age_range_index');
            });
        }
    }

    public function down(): void
    {
        foreach (['room_daily_child_prices', 'hotel_child_age_ranges', 'room_daily_prices'] as $table) {
            if (Schema::hasTable($table) && DB::table($table)->exists()) {
                throw new RuntimeException("Cannot roll back Phase 08 pricing schema while {$table} contains data.");
            }
        }
        if (Schema::hasColumn('room_meal_plans', 'first_priced_at') && DB::table('room_meal_plans')->whereNotNull('first_priced_at')->exists()) {
            throw new RuntimeException('Cannot roll back Phase 08 while a meal plan has pricing history.');
        }
        if (Schema::hasColumn('room_meal_plans', 'base_price') && DB::table('room_meal_plans')->whereNotNull('base_price')->exists()) {
            throw new RuntimeException('Cannot roll back Phase 08 while base prices are assigned.');
        }
        Schema::dropIfExists('room_daily_child_prices');
        Schema::dropIfExists('hotel_child_age_ranges');
        Schema::dropIfExists('room_daily_prices');

        if (Schema::hasColumn('room_meal_plans', 'first_priced_at')) {
            Schema::table('room_meal_plans', fn (Blueprint $table) => $table->dropColumn('first_priced_at'));
        }
        if (Schema::hasColumn('room_meal_plans', 'base_price')) {
            Schema::table('room_meal_plans', fn (Blueprint $table) => $table->dropColumn('base_price'));
        }
    }
};
