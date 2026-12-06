<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_bank_items', function (Blueprint $table): void {
            $table->id();
            $table->string('scope', 16);
            $table->text('question');
            $table->longText('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['scope', 'is_active', 'sort_order', 'id'], 'faq_bank_scope_active_order_idx');
        });

        Schema::create('faq_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faq_bank_item_id')->constrained('faq_bank_items')->cascadeOnDelete();
            $table->string('owner_type', 16);
            $table->unsignedBigInteger('owner_id');
            $table->timestamps();
            $table->unique(['faq_bank_item_id', 'owner_type', 'owner_id'], 'faq_assignment_owner_unique');
            $table->index(['owner_type', 'owner_id'], 'faq_assignment_owner_idx');
        });

        Schema::create('custom_faqs', function (Blueprint $table): void {
            $table->id();
            $table->string('owner_type', 16);
            $table->unsignedBigInteger('owner_id');
            $table->text('question');
            $table->longText('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['owner_type', 'owner_id', 'is_active', 'sort_order', 'id'], 'custom_faq_owner_active_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_faqs');
        Schema::dropIfExists('faq_assignments');
        Schema::dropIfExists('faq_bank_items');
    }
};
