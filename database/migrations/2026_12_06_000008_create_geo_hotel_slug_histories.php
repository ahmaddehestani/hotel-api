<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['hotel' => 'hotels', 'city' => 'cities', 'province' => 'provinces'] as $owner => $parent) {
            Schema::create($owner.'_slug_histories', function (Blueprint $table) use ($owner, $parent): void {
                $table->id();
                $table->foreignId($owner.'_id')->constrained($parent)->cascadeOnDelete();
                $table->string('slug', 200)->unique();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['province', 'city', 'hotel'] as $owner) Schema::dropIfExists($owner.'_slug_histories');
    }
};
