<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preflight before DDL: never guess which pre-existing administrator is the owner.
        // Deploy with writes paused. Fresh databases are provisioned by AdminUserSeeder.
        $hasMarker = Schema::hasColumn('users', 'primary_admin_key');
        $marked = $hasMarker ? User::query()->where('primary_admin_key', User::PRIMARY_ADMIN_KEY)->first() : null;
        $candidate = $marked ?? User::query()->where('email', AdminUserSeeder::INITIAL_EMAIL)->first();

        if (User::query()->exists() && (! $candidate || ! $candidate->hasRole('admin'))) {
            throw new \RuntimeException('Cannot identify the seeded administrator. Verify the owner account before migration.');
        }

        if (! $hasMarker) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('primary_admin_key', 32)->nullable();
            });
        }
        // MySQL DDL is not transactional; tolerate a retry after adding the column.
        if (! Schema::hasIndex('users', ['primary_admin_key'], 'unique')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unique('primary_admin_key');
            });
        }

        if ($candidate !== null && $marked === null) {
            DB::table('users')->where('id', $candidate->getKey())->update([
                'primary_admin_key' => User::PRIMARY_ADMIN_KEY,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['primary_admin_key']);
            $table->dropColumn('primary_admin_key');
        });
    }
};
