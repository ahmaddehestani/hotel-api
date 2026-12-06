<?php

use App\Enums\SeoStaticPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const OWNERS = ['hotel' => 'hotels', 'article' => 'articles', 'landing' => 'landings', 'attraction' => 'attractions', 'city' => 'cities', 'province' => 'provinces'];

    public function up(): void
    {
        Schema::create('seo_static_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 100)->unique();
            $table->timestamps();
        });
        foreach (SeoStaticPage::cases() as $page) {
            DB::table('seo_static_pages')->insert(['key' => $page->value]);
        }
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'sqlite'], true)) {
            throw new RuntimeException('SEO deletion triggers require MySQL or SQLite.');
        }
        foreach (self::OWNERS as $type => $table) {
            $cast = $driver === 'mysql' ? 'CAST(OLD.id AS CHAR)' : 'CAST(OLD.id AS TEXT)';
            DB::unprepared("CREATE TRIGGER seo_cleanup_{$table} AFTER DELETE ON {$table} FOR EACH ROW DELETE FROM seo_metadata WHERE owner_type = '{$type}' AND owner_key = {$cast}");
        }
    }

    public function down(): void
    {
        foreach (self::OWNERS as $table) DB::unprepared("DROP TRIGGER IF EXISTS seo_cleanup_{$table}");
        Schema::dropIfExists('seo_static_pages');
    }
};
