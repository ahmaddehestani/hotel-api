<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attraction_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'id']);
        });

        Schema::create('attractions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attraction_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->string('name', 200);
            $table->string('slug', 200)->unique();
            $table->string('excerpt', 1000)->nullable();
            $table->longText('content');
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['attraction_category_id', 'is_active', 'published_at', 'id'], 'attractions_publication_index');
            $table->index(['city_id', 'is_active', 'published_at', 'id'], 'attractions_city_publication_index');
        });

        Schema::create('attraction_slug_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attraction_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 200)->unique();
            $table->timestamps();
            $table->index(['attraction_id', 'id']);
        });

        Schema::create('attraction_hotel', function (Blueprint $table): void {
            $table->foreignId('attraction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('distance_meters');
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['attraction_id', 'hotel_id']);
            $table->index(['hotel_id', 'sort_order', 'attraction_id'], 'attraction_hotel_hotel_order_index');
            $table->index(['attraction_id', 'sort_order', 'hotel_id'], 'attraction_hotel_attraction_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attraction_hotel');
        Schema::dropIfExists('attraction_slug_histories');
        Schema::dropIfExists('attractions');
        Schema::dropIfExists('attraction_categories');
    }
};
