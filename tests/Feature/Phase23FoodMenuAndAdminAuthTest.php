<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Tests\Support\DomainApiTestCase;

class Phase23FoodMenuAndAdminAuthTest extends DomainApiTestCase
{
    private const CHANGE = '/api/v1/admin/auth/change-password';
    private const LOGIN = '/api/v1/admin/auth/login';

    public function test_food_menu_is_optional_nullable_and_visible_in_both_detail_responses(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $menu = 'صبحانه بوفه آزاد و شام ایرانی';
        $base = ['city_id' => $city->id, 'name' => 'Menu hotel', 'slug' => 'menu-hotel', 'is_active' => true, 'is_published' => true];
        $id = $this->postJson('/api/v1/admin/hotels', $base + ['food_menu' => $menu])
            ->assertCreated()->assertJsonPath('data.food_menu', $menu)->json('data.id');
        $url = '/api/v1/admin/hotels/'.$id;
        $public = '/api/v1/hotels/menu-hotel';
        $this->getJson($public)->assertOk()->assertJsonPath('data.food_menu', $menu);
        $this->getJson($url)->assertOk()->assertJsonPath('data.food_menu', $menu);
        $this->putJson($url, ['food_menu' => 'New menu'])->assertOk()->assertJsonPath('data.food_menu', 'New menu');
        $this->patchJson($url, ['name' => 'Updated hotel'])->assertOk()->assertJsonPath('data.food_menu', 'New menu');
        $this->patchJson($url, ['food_menu' => null])->assertOk()->assertJsonPath('data.food_menu', null);
        $this->getJson($public)->assertOk()->assertJsonPath('data.food_menu', null);

        $this->postJson('/api/v1/admin/hotels', array_replace($base, ['slug' => 'no-menu-hotel']))
            ->assertCreated()->assertJsonPath('data.food_menu', null);
        foreach ([['not text'], 42, str_repeat('😀', 16384)] as $invalid) {
            $this->patchJson($url, ['food_menu' => $invalid])->assertUnprocessable()->assertJsonValidationErrors('food_menu');
        }
        $this->patchJson($url, ['food_menu' => str_repeat('😀', 16383)])->assertOk();
    }

    public function test_only_marked_admin_may_login_or_use_preexisting_tokens(): void
    {
        $admin = $this->createAdmin();
        $member = User::query()->create(['name' => 'Member', 'email' => 'member@example.test', 'password' => 'test-password']);
        $other = User::query()->create(['name' => 'Other administrator', 'email' => 'other@example.test', 'password' => 'test-password']);
        $other->assignRole(Role::findOrCreate('admin', 'web'));

        foreach ([$member, $other] as $user) {
            $this->postJson(self::LOGIN, ['email' => $user->email, 'password' => 'test-password'])->assertUnauthorized();
            $token = $user->createToken('legacy')->plainTextToken;
            $this->withToken($token)->getJson('/api/v1/admin/auth/me')->assertForbidden();
            $this->withToken($token)->patchJson(self::CHANGE, $this->passwordPayload())->assertForbidden();
            $this->app['auth']->forgetGuards();
        }
        $this->withHeaders(['Authorization' => ''])->postJson(self::LOGIN, ['email' => $admin->email, 'password' => 'test-password'])->assertOk();
        $this->assertSame(1, $admin->tokens()->count());
    }

    public function test_user_store_and_registration_routes_are_absent(): void
    {
        $this->signInAsAdmin();
        $this->assertNull(Route::getRoutes()->getByName('api.v1.admin.users.store'));
        foreach (Route::getRoutes() as $route) {
            $this->assertNotSame(UserController::class.'@store', $route->getActionName());
            $this->assertDoesNotMatchRegularExpression('~(?:^|/)(?:register|registration|signup)(?:/|$)~i', $route->uri());
        }
        $this->postJson('/api/v1/admin/users', [])->assertStatus(405);
        $this->getJson('/api/v1/admin/users')->assertOk();
        $this->assertNotNull(Route::getRoutes()->getByName('api.v1.admin.users.show'));
        $this->assertNotNull(Route::getRoutes()->getByName('api.v1.admin.users.update'));
    }

    private function passwordPayload(array $overrides = []): array
    {
        return array_replace([
            'current_password' => 'test-password',
            'password' => 'a-new-test-password!',
            'password_confirmation' => 'a-new-test-password!',
        ], $overrides);
    }

    public function test_password_change_rejects_bad_credentials_and_preserves_tokens(): void
    {
        $this->patchJson(self::CHANGE, $this->passwordPayload())->assertUnauthorized();
        $admin = $this->createAdmin();
        $token = $admin->createToken('current')->plainTextToken;
        foreach ([
            ['current_password' => 'wrong'],
            ['password' => 'short', 'password_confirmation' => 'short'],
            ['password_confirmation' => 'mismatch'],
            ['password' => 'test-password', 'password_confirmation' => 'test-password'],
            ['password' => str_repeat('😀', 19), 'password_confirmation' => str_repeat('😀', 19)],
        ] as $index => $overrides) {
            $this->withToken($token)->patchJson(self::CHANGE, $this->passwordPayload($overrides))
                ->assertUnprocessable()->assertJsonValidationErrors($index === 0 ? 'current_password' : 'password');
        }
        $this->withToken($token)->patchJson(self::CHANGE, $this->passwordPayload())->assertTooManyRequests();
        $this->assertTrue(Hash::check('test-password', $admin->fresh()->password));
        $this->assertSame(1, $admin->tokens()->count());
    }

    public function test_password_change_revokes_every_token_and_reseeding_preserves_the_new_password(): void
    {
        $this->seed(AdminUserSeeder::class);
        $admin = User::query()->where('primary_admin_key', User::PRIMARY_ADMIN_KEY)->firstOrFail();
        $admin->update(['password' => 'test-password']);
        $current = $admin->createToken('current')->plainTextToken;
        $previous = $admin->createToken('previous')->plainTextToken;
        $this->withToken($current)->patchJson(self::CHANGE, $this->passwordPayload())
            ->assertOk()->assertExactJson(['data' => [], 'message' => 'Password changed successfully.']);
        $this->assertSame(0, $admin->tokens()->count());
        $this->assertTrue(Hash::check('a-new-test-password!', $admin->fresh()->password));

        foreach ([$current, $previous] as $token) {
            $this->app['auth']->forgetGuards();
            $this->withToken($token)->getJson('/api/v1/admin/auth/me')->assertUnauthorized();
        }

        // Changing profile email does not change the durable primary identity.
        $admin->update(['email' => 'renamed@example.test']);
        $newHash = $admin->fresh()->password;
        $this->seed(AdminUserSeeder::class);
        $this->assertSame(1, User::query()->count());
        $this->assertSame($newHash, $admin->fresh()->password);
        $this->assertSame('renamed@example.test', $admin->fresh()->email);
        $this->withHeaders(['Authorization' => ''])->postJson(self::LOGIN, ['email' => $admin->email, 'password' => 'test-password'])->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $login = $this->postJson(self::LOGIN, ['email' => $admin->email, 'password' => 'a-new-test-password!'])->assertOk();
        $this->withToken($login->json('data.token'))->getJson('/api/v1/admin/auth/me')->assertOk();
    }

    public function test_primary_marker_is_not_an_api_writable_attribute(): void
    {
        $admin = $this->signInAsAdmin();
        $member = User::query()->create(['name' => 'Member', 'email' => 'member@example.test', 'password' => 'test-password']);
        $this->patchJson('/api/v1/admin/users/'.$member->id, ['name' => 'Updated Member', 'primary_admin_key' => User::PRIMARY_ADMIN_KEY])->assertOk();
        $this->assertNull($member->fresh()->primary_admin_key);
        $this->assertTrue($admin->fresh()->isPrimaryAdmin());
    }
}
