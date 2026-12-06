<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['hotel' => 'hotels', 'city' => 'cities', 'province' => 'provinces', 'article' => 'articles', 'landing' => 'landings', 'attraction' => 'attractions'];

    public function up(): void
    {
        if (! Schema::hasTable('slug_namespace_locks')) {
            Schema::create('slug_namespace_locks', function (Blueprint $table): void { $table->string('scope', 32)->primary(); });
        }
        if (! Schema::hasTable('slug_reservations')) {
            Schema::create('slug_reservations', function (Blueprint $table): void {
                $table->id(); $table->string('scope', 32); $table->string('slug', 200); $table->unsignedBigInteger('owner_id');
                $table->unique(['scope', 'slug']); $table->index(['scope', 'owner_id']);
            });
        }
        foreach (self::TABLES as $type => $table) {
            DB::table('slug_namespace_locks')->insertOrIgnore(['scope' => $type]);
            DB::transaction(function () use ($type, $table): void {
                DB::table('slug_namespace_locks')->where('scope', $type)->lockForUpdate()->first();
                foreach (DB::table($table)->select(['id', 'slug'])->orderBy('id')->cursor() as $row) {
                    $this->reserve($type, $row->slug, $row->id);
                }
                foreach (DB::table($type.'_slug_histories')->select([$type.'_id as owner_id', 'slug'])->orderBy('id')->cursor() as $row) {
                    $this->reserve($type, $row->slug, $row->owner_id);
                }
            });
        }
    }

    private function reserve(string $scope, string $slug, int $id): void
    {
        $existing = DB::table('slug_reservations')->where('scope', $scope)->where('slug', $slug)->first();
        if ($existing && (int) $existing->owner_id !== $id) {
            throw new RuntimeException("Slug collision in {$scope}: {$slug}, owners {$existing->owner_id} and {$id}.");
        }
        if (! $existing) DB::table('slug_reservations')->insert(['scope' => $scope, 'slug' => $slug, 'owner_id' => $id]);
    }

    public function down(): void
    {
        Schema::dropIfExists('slug_reservations');
        Schema::dropIfExists('slug_namespace_locks');
    }
};
