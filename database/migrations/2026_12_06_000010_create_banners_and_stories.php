<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 200);
            $table->string('placement', 32);
            $table->string('link_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->index(['placement', 'is_active', 'sort_order', 'id']);
        });
        Schema::create('story_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 200);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'id']);
        });
        Schema::create('story_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('story_group_id')->constrained()->restrictOnDelete();
            $table->string('media_type', 16);
            $table->string('link_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedSmallInteger('duration_seconds')->nullable();
            $table->timestamps();
            $table->index(['story_group_id', 'sort_order', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_items');
        Schema::dropIfExists('story_groups');
        Schema::dropIfExists('banners');
    }
};
