<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('mobile', 32);
            $table->string('subject', 255);
            $table->text('body');
            $table->string('email')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });
        Schema::create('article_daily_views', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedBigInteger('views')->default(0);
            $table->unique(['article_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_daily_views');
        Schema::dropIfExists('contact_messages');
    }
};
