<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    // The existing seeder identity, used only for the one-time migration/bootstrap.
    public const INITIAL_EMAIL = 'admin@gmail.com';

    public function run(): void
    {


        DB::transaction(function (): void {
            $user = User::query()->where('primary_admin_key', User::PRIMARY_ADMIN_KEY)->lockForUpdate()->first();
            if ($user !== null) {
                if (! $user->isPrimaryAdmin()) {
                    throw new \RuntimeException('The primary administrator must retain the administrator role.');
                }

                return;
            }

            // Do not infer identity or promote an existing account on a later seeder run.
            if (User::query()->exists()) {
                throw new \RuntimeException('Primary administrator identity is missing; verify the existing account before seeding.');
            }

            $role = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

            $user = new User([
                'name' => 'admin',
                'email' => self::INITIAL_EMAIL,
                'password' => 'admin',
            ]);

            $user->forceFill(['primary_admin_key' => User::PRIMARY_ADMIN_KEY])->save();
            $user->assignRole($role);
        });

        $this->command?->info('Primary administrator is provisioned. Existing credentials were preserved.');
    }
}
