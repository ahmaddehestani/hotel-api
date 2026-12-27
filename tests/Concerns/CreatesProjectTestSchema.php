<?php

namespace Tests\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesProjectTestSchema
{
    protected function createProjectTestSchema(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('primary_admin_key', 32)->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        Schema::create('model_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->index(['model_id', 'model_type']);
            $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
            $table->primary(['permission_id', 'model_id', 'model_type']);
        });

        Schema::create('model_has_roles', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->index(['model_id', 'model_type']);
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            $table->primary(['role_id', 'model_id', 'model_type']);
        });

        Schema::create('role_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('provinces', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('hotel_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('province_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->boolean('is_featured_homepage')->default(false);
            $table->boolean('is_featured_blog')->default(false);
            $table->unsignedInteger('homepage_sort_order')->default(0);
            $table->unsignedInteger('blog_sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('streets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
            $table->unique(['city_id', 'name']);
            $table->unique(['city_id', 'id']);
        });

        Schema::create('amenity_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('amenities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('amenity_category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
            $table->index(['amenity_category_id', 'name']);
        });

        Schema::create('hotels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->foreignId('hotel_type_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('street_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->mediumText('description')->nullable();
            $table->text('food_menu')->nullable();
            $table->string('full_name')->nullable();
            $table->unsignedTinyInteger('star_rating')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->unsignedSmallInteger('year_built')->nullable();
            $table->unsignedSmallInteger('year_renovated')->nullable();
            $table->unsignedSmallInteger('floor_count')->nullable();
            $table->unsignedInteger('total_rooms')->nullable();
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_hunt')->default(false);
            $table->boolean('is_active')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->foreign(['city_id', 'street_id'])
                ->references(['city_id', 'id'])
                ->on('streets')
                ->restrictOnDelete();
            $table->index(['city_id', 'street_id']);
            $table->index('is_hunt');
            $table->index(['is_active', 'is_published']);
        });

        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('base_capacity');
            $table->unsignedSmallInteger('extra_capacity')->default(0);
            $table->unsignedSmallInteger('bed_count')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('first_priced_at')->nullable();
            $table->timestamps();
            $table->unique(['hotel_id', 'name'], 'rooms_hotel_id_name_unique');
            $table->index(['hotel_id', 'is_active', 'sort_order', 'id'], 'rooms_visibility_order_index');
        });

        Schema::create('room_meal_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('meal_plan_type', 32);
            $table->unsignedBigInteger('base_price')->nullable();
            $table->timestamp('first_priced_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['room_id', 'name']);
            $table->unique(['room_id', 'meal_plan_type'], 'room_meal_plans_room_type_unique');
            $table->index(['room_id', 'is_active', 'sort_order', 'id'], 'room_meal_plans_visibility_order_index');
        });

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

        Schema::create('hotel_child_age_ranges', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('min_age');
            $table->unsignedSmallInteger('max_age');
            $table->timestamps();
            $table->unique(['hotel_id', 'min_age', 'max_age'], 'hotel_child_age_ranges_span_unique');
        });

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

        Schema::create('amenity_hotel', function (Blueprint $table): void {
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->primary(['hotel_id', 'amenity_id']);
        });

        Schema::create('amenity_room', function (Blueprint $table): void {
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->primary(['amenity_id', 'room_id']);
        });

        Schema::create('hotel_policies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['hotel_id', 'sort_order']);
        });

        Schema::create('hotel_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('author_name');
            $table->string('mobile', 16)->nullable();
            $table->string('email')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->boolean('is_approved')->default(false);
            $table->string('status', 16)->default('pending');
            $table->text('manager_reply')->nullable();
            $table->timestamp('manager_replied_at')->nullable();
            $table->timestamps();
            $table->index(['hotel_id', 'is_approved']);
            $table->index(['hotel_id', 'status', 'created_at', 'id']);
        });

        Schema::create('faq_bank_items', function (Blueprint $table): void {
            $table->id();
            $table->string('scope', 16);
            $table->text('question');
            $table->text('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['scope', 'is_active', 'sort_order', 'id']);
        });

        Schema::create('landing_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'id']);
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
            $table->index(['landing_category_id', 'is_active', 'published_at', 'id']);
            $table->index(['is_featured_homepage', 'homepage_sort_order', 'published_at', 'id']);
        });

        Schema::create('landing_hotel', function (Blueprint $table): void {
            $table->foreignId('landing_id')->constrained('landings')->cascadeOnDelete();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['landing_id', 'hotel_id']);
            $table->index(['landing_id', 'sort_order', 'hotel_id']);
        });

        Schema::create('landing_slug_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('landing_id')->constrained('landings')->cascadeOnDelete();
            $table->string('slug', 200)->unique();
            $table->timestamps();
            $table->index(['landing_id', 'id']);
        });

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

        Schema::create('attraction_categories', function (Blueprint $table): void {
            $table->id(); $table->string('name', 150); $table->string('slug', 180)->unique();
            $table->boolean('is_active')->default(true); $table->unsignedInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('attractions', function (Blueprint $table): void {
            $table->id(); $table->foreignId('attraction_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('city_id')->constrained()->restrictOnDelete(); $table->string('name', 200); $table->string('slug', 200)->unique();
            $table->string('excerpt', 1000)->nullable(); $table->longText('content'); $table->text('address')->nullable();
            $table->boolean('is_active')->default(true); $table->timestamp('published_at')->nullable(); $table->timestamps();
        });
        Schema::create('attraction_slug_histories', function (Blueprint $table): void {
            $table->id(); $table->foreignId('attraction_id')->constrained()->cascadeOnDelete(); $table->string('slug', 200)->unique(); $table->timestamps();
        });
        Schema::create('attraction_hotel', function (Blueprint $table): void {
            $table->foreignId('attraction_id')->constrained()->cascadeOnDelete(); $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('distance_meters'); $table->unsignedInteger('sort_order')->default(0); $table->primary(['attraction_id', 'hotel_id']);
        });

        Schema::create('faq_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faq_bank_item_id')->constrained('faq_bank_items')->cascadeOnDelete();
            $table->string('owner_type', 16);
            $table->unsignedBigInteger('owner_id');
            $table->timestamps();
            $table->unique(['faq_bank_item_id', 'owner_type', 'owner_id']);
            $table->index(['owner_type', 'owner_id']);
        });

        Schema::create('custom_faqs', function (Blueprint $table): void {
            $table->id();
            $table->string('owner_type', 16);
            $table->unsignedBigInteger('owner_id');
            $table->text('question');
            $table->text('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['owner_type', 'owner_id', 'is_active', 'sort_order', 'id']);
        });

        Schema::create('review_submission_claims', function (Blueprint $table): void {
            $table->id();
            $table->string('reviewable_type', 32);
            $table->unsignedBigInteger('reviewable_id');
            $table->char('mobile_hash', 64);
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->unique(['reviewable_type', 'reviewable_id', 'mobile_hash']);
            $table->index('expires_at');
        });

        Schema::create('review_submission_rate_limits', function (Blueprint $table): void {
            $table->id();
            $table->char('key_hash', 64)->unique();
            $table->unsignedSmallInteger('hits')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->index('expires_at');
        });

        Schema::create('gallery_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shared_media_owners', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
        \Illuminate\Support\Facades\DB::table('shared_media_owners')->insert([
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->morphs('model');
            $table->foreignId('gallery_category_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('collection_name');
            $table->string('name');
            $table->string('file_name');
            $table->string('mime_type')->nullable();
            $table->string('disk');
            $table->string('conversions_disk')->nullable();
            $table->unsignedBigInteger('size');
            $table->json('manipulations');
            $table->json('custom_properties');
            $table->json('generated_conversions');
            $table->json('responsive_images');
            $table->unsignedInteger('order_column')->nullable()->index();
            $table->nullableTimestamps();
        });

        Schema::create('hotel_gallery_media', function (Blueprint $table): void {
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('gallery_category_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->primary(['hotel_id', 'media_id']);
        });

        Schema::create('seo_metadata', function (Blueprint $table): void {
            $table->id(); $table->string('owner_type', 32); $table->string('owner_key', 100);
            $table->string('meta_title', 255)->nullable(); $table->text('meta_description')->nullable();
            $table->text('canonical_url')->nullable(); $table->boolean('is_indexable')->nullable();
            $table->boolean('is_followable')->nullable(); $table->string('og_title', 255)->nullable();
            $table->text('og_description')->nullable(); $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->timestamps(); $table->unique(['owner_type', 'owner_key']);
        });
        Schema::create('seo_static_pages', function (Blueprint $table): void {
            $table->id(); $table->string('key', 100)->unique(); $table->timestamps();
        });
        foreach (\App\Enums\SeoStaticPage::cases() as $page) {
            \Illuminate\Support\Facades\DB::table('seo_static_pages')->insert(['key' => $page->value]);
        }
        foreach (['hotel' => 'hotels', 'article' => 'articles', 'landing' => 'landings', 'attraction' => 'attractions', 'city' => 'cities', 'province' => 'provinces'] as $type => $table) {
            \Illuminate\Support\Facades\DB::unprepared("CREATE TRIGGER seo_cleanup_{$table} AFTER DELETE ON {$table} FOR EACH ROW BEGIN DELETE FROM seo_metadata WHERE owner_type = '{$type}' AND owner_key = CAST(OLD.id AS TEXT); END");
        }
        foreach (['hotel' => 'hotels', 'city' => 'cities', 'province' => 'provinces'] as $owner => $parent) {
            Schema::create($owner.'_slug_histories', function (Blueprint $table) use ($owner, $parent): void {
                $table->id(); $table->foreignId($owner.'_id')->constrained($parent)->cascadeOnDelete();
                $table->string('slug', 200)->unique(); $table->timestamps();
            });
        }
        Schema::create('slug_namespace_locks', function (Blueprint $table): void { $table->string('scope', 32)->primary(); });
        Schema::create('slug_reservations', function (Blueprint $table): void {
            $table->id(); $table->string('scope', 32); $table->string('slug', 200); $table->unsignedBigInteger('owner_id');
            $table->unique(['scope', 'slug']); $table->index(['scope', 'owner_id']);
        });
        foreach (['hotel', 'city', 'province', 'article', 'landing', 'attraction'] as $scope) {
            \Illuminate\Support\Facades\DB::table('slug_namespace_locks')->insert(['scope' => $scope]);
        }
        Schema::create('banners', function (Blueprint $table): void {
            $table->id(); $table->string('title', 200); $table->string('placement', 32); $table->string('link_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable(); $table->timestamp('ends_at')->nullable(); $table->timestamps();
        });
        Schema::create('story_groups', function (Blueprint $table): void {
            $table->id(); $table->string('title', 200); $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true); $table->timestamp('starts_at')->nullable(); $table->timestamp('ends_at')->nullable(); $table->timestamps();
        });
        Schema::create('story_items', function (Blueprint $table): void {
            $table->id(); $table->foreignId('story_group_id')->constrained()->restrictOnDelete(); $table->string('media_type', 16);
            $table->string('link_url', 2048)->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->unsignedSmallInteger('duration_seconds')->nullable(); $table->timestamps();
        });
    }
}
