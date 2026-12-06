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
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'sqlite'], true)) {
            throw new RuntimeException('SEO deletion triggers require MySQL or SQLite.');
        }
        if (! Schema::hasTable('seo_static_pages')) {
            Schema::create('seo_static_pages', function (Blueprint $table): void {
                $table->id();
                $table->string('key', 100)->unique();
                $table->timestamps();
            });
        }
        foreach (SeoStaticPage::cases() as $page) {
            DB::table('seo_static_pages')->insertOrIgnore(['key' => $page->value]);
        }
        foreach (self::OWNERS as $type => $table) {
            $name = "seo_cleanup_{$table}";
            $cast = $driver === 'mysql' ? 'CAST(OLD.id AS CHAR)' : 'CAST(OLD.id AS TEXT)';
            $body = "DELETE FROM seo_metadata WHERE owner_type = '{$type}' AND owner_key = {$cast}";
            if ($driver === 'mysql') {
                $existing = DB::selectOne('SELECT ACTION_STATEMENT AS statement, EVENT_OBJECT_TABLE AS target_table, EVENT_MANIPULATION AS event_name, ACTION_TIMING AS timing FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE() AND TRIGGER_NAME = ?', [$name]);
            } else {
                $existing = DB::selectOne("SELECT sql AS statement, tbl_name AS target_table FROM sqlite_master WHERE type = 'trigger' AND name = ?", [$name]);
            }
            if ($existing) {
                $statement = strtolower(preg_replace('/\\s+/', ' ', (string) $existing->statement));
                if ($existing->target_table !== $table || ! str_contains($statement, strtolower($body))
                    || ($driver === 'mysql' && (strtoupper($existing->event_name) !== 'DELETE' || strtoupper($existing->timing) !== 'AFTER'))) {
                    throw new RuntimeException("Existing trigger {$name} does not match the SEO cleanup definition.");
                }
                continue;
            }
            $triggerBody = $driver === 'sqlite' ? "BEGIN {$body}; END" : $body;
            DB::unprepared("CREATE TRIGGER {$name} AFTER DELETE ON {$table} FOR EACH ROW {$triggerBody}");
        }
    }

    public function down(): void
    {
        if (DB::table('seo_metadata')->where('owner_type', 'static_page')->exists()
            || DB::table('media')->where('model_type', (new \App\Models\SeoStaticPageOwner)->getMorphClass())->exists()) {
            throw new RuntimeException('Remove static SEO metadata and its media before rolling back this migration.');
        }
        foreach (self::OWNERS as $table) DB::unprepared("DROP TRIGGER IF EXISTS seo_cleanup_{$table}");
        Schema::dropIfExists('seo_static_pages');
    }
};
