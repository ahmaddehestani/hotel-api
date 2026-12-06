<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('hotel_reviews', 'mobile')) {
            Schema::table('hotel_reviews', fn (Blueprint $table) => $table->string('mobile', 16)->nullable()->after('author_name'));
        }
        if (!Schema::hasColumn('hotel_reviews', 'email')) {
            Schema::table('hotel_reviews', fn (Blueprint $table) => $table->string('email')->nullable()->after('mobile'));
        }
        if (!Schema::hasColumn('hotel_reviews', 'status')) {
            // Do not define a default while adding the column: MySQL can materialize it
            // for every legacy row, which would mask the is_approved backfill below.
            Schema::table('hotel_reviews', fn (Blueprint $table) => $table->string('status', 16)->nullable()->after('is_approved'));
        }

        DB::table('hotel_reviews')->whereNull('status')->where('is_approved', true)->update(['status' => 'approved']);
        DB::table('hotel_reviews')->whereNull('status')->where('is_approved', false)->update(['status' => 'pending']);

        if (!Schema::hasIndex('hotel_reviews', 'hotel_reviews_status_order_idx')) {
            Schema::table('hotel_reviews', fn (Blueprint $table) => $table->index(['hotel_id', 'status', 'created_at', 'id'], 'hotel_reviews_status_order_idx'));
        }
        if (!Schema::hasIndex('hotel_reviews', 'hotel_reviews_status_date_idx')) {
            Schema::table('hotel_reviews', fn (Blueprint $table) => $table->index(['status', 'created_at'], 'hotel_reviews_status_date_idx'));
        }

        if (!Schema::hasTable('review_submission_claims')) {
            Schema::create('review_submission_claims', function (Blueprint $table): void {
                $table->id();
                $table->string('reviewable_type', 32);
                $table->unsignedBigInteger('reviewable_id');
                $table->char('mobile_hash', 64);
                $table->timestamp('expires_at');
                $table->timestamps();
                $table->unique(['reviewable_type', 'reviewable_id', 'mobile_hash'], 'review_submission_claim_unique');
                $table->index('expires_at');
            });
        }

        if (!Schema::hasTable('review_submission_rate_limits')) {
            Schema::create('review_submission_rate_limits', function (Blueprint $table): void {
                $table->id();
                $table->char('key_hash', 64)->unique();
                $table->unsignedSmallInteger('hits')->default(0);
                $table->timestamp('expires_at');
                $table->timestamps();
                $table->index('expires_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hotel_reviews') && (
            (Schema::hasColumn('hotel_reviews', 'mobile') && DB::table('hotel_reviews')->whereNotNull('mobile')->exists())
            || (Schema::hasColumn('hotel_reviews', 'email') && DB::table('hotel_reviews')->whereNotNull('email')->exists())
            || (Schema::hasColumn('hotel_reviews', 'status') && DB::table('hotel_reviews')->whereNotNull('status')->whereNotIn('status', ['pending', 'approved'])->exists())
        )) {
            throw new RuntimeException('Cannot roll back guest review data without losing submitted contact details or moderation states.');
        }

        if ((Schema::hasTable('review_submission_claims') && DB::table('review_submission_claims')->exists())
            || (Schema::hasTable('review_submission_rate_limits') && DB::table('review_submission_rate_limits')->exists())) {
            throw new RuntimeException('Cannot roll back while review submission protection records exist.');
        }

        Schema::dropIfExists('review_submission_rate_limits');
        Schema::dropIfExists('review_submission_claims');
        if (Schema::hasTable('hotel_reviews')) {
            foreach (['hotel_reviews_status_order_idx', 'hotel_reviews_status_date_idx'] as $index) {
                if (Schema::hasIndex('hotel_reviews', $index)) {
                    Schema::table('hotel_reviews', fn (Blueprint $table) => $table->dropIndex($index));
                }
            }
            $columns = array_values(array_filter(['mobile', 'email', 'status'], fn (string $column): bool => Schema::hasColumn('hotel_reviews', $column)));
            if ($columns !== []) {
                Schema::table('hotel_reviews', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
    }
};
