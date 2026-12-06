<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 200)->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'id']);
        });

        Schema::create('articles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('article_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->string('excerpt', 1000)->nullable();
            $table->longText('content');
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured_homepage')->default(false);
            $table->unsignedInteger('homepage_sort_order')->default(0);
            $table->timestamps();
            $table->index(['article_category_id', 'is_active', 'published_at', 'id'], 'articles_publication_index');
            $table->index(['is_featured_homepage', 'homepage_sort_order', 'published_at', 'id'], 'articles_homepage_index');
        });

        Schema::create('article_slug_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 200)->unique();
            $table->timestamps();
            $table->index(['article_id', 'id']);
        });

        Schema::create('article_hotel', function (Blueprint $table): void {
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['article_id', 'hotel_id']);
            $table->index(['article_id', 'sort_order', 'hotel_id']);
        });

        Schema::create('article_landing', function (Blueprint $table): void {
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('landing_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['article_id', 'landing_id']);
            $table->index(['article_id', 'sort_order', 'landing_id']);
        });

        Schema::create('article_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->string('author_name', 120);
            $table->string('mobile', 16);
            $table->string('email')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->string('status', 16)->default('pending');
            $table->text('manager_reply')->nullable();
            $table->timestamp('manager_replied_at')->nullable();
            $table->timestamps();
            $table->index(['article_id', 'status', 'created_at', 'id'], 'article_reviews_public_index');
            $table->index(['status', 'created_at', 'id'], 'article_reviews_moderation_index');
            $table->index(['rating', 'created_at', 'id'], 'article_reviews_rating_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_reviews');
        Schema::dropIfExists('article_landing');
        Schema::dropIfExists('article_hotel');
        Schema::dropIfExists('article_slug_histories');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('article_categories');
    }
};
