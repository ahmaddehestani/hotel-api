<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'id'], 'landing_categories_public_order_idx');
        });

        Schema::create('landings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('landing_category_id')->constrained('landing_categories')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->string('excerpt', 1000)->nullable();
            $table->longText('content');
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured_homepage')->default(false);
            $table->unsignedInteger('homepage_sort_order')->default(0);
            $table->timestamps();
            $table->index(['landing_category_id', 'is_active', 'published_at', 'id'], 'landings_public_category_idx');
            $table->index(['is_featured_homepage', 'homepage_sort_order', 'published_at', 'id'], 'landings_homepage_order_idx');
        });

        Schema::create('landing_hotel', function (Blueprint $table): void {
            $table->foreignId('landing_id')->constrained('landings')->cascadeOnDelete();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['landing_id', 'hotel_id'], 'landing_hotel_primary');
            $table->index(['landing_id', 'sort_order', 'hotel_id'], 'landing_hotel_order_idx');
        });

        Schema::create('landing_slug_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('landing_id')->constrained('landings')->cascadeOnDelete();
            $table->string('slug', 200)->unique();
            $table->timestamps();
            $table->index(['landing_id', 'id'], 'landing_slug_history_landing_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_slug_histories');
        Schema::dropIfExists('landing_hotel');
        Schema::dropIfExists('landings');
        Schema::dropIfExists('landing_categories');
    }
};
