<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->unsignedBigInteger('id')->primary();
            foreach (['site_name', 'phone', 'email', 'address', 'working_hours', 'copyright', 'frontend_url'] as $name) {
                $table->string($name, 2048)->nullable();
            }
            $table->json('social_links')->nullable();
            $table->text('footer_text')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('site_settings'); }
};
