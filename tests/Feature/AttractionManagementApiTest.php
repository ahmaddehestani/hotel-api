<?php

namespace Tests\Feature;

use App\Models\AttractionCategory;
use App\Models\User;
use Tests\Support\DomainApiTestCase;

class AttractionManagementApiTest extends DomainApiTestCase
{
    public function test_authentication_and_admin_role_are_required(): void
    {
        $this->getJson('/api/v1/admin/attractions')->assertUnauthorized();

        $user = User::query()->create(['name' => 'User', 'email' => 'user@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/attraction-categories')->assertForbidden();
    }

    public function test_admin_manages_categories_and_attractions_with_filters_and_validation(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $categoryId = $this->postJson('/api/v1/admin/attraction-categories', ['name' => 'Museum', 'slug' => 'museum'])
            ->assertCreated()->json('data.id');
        $this->patchJson('/api/v1/admin/attraction-categories/'.$categoryId, ['name' => 'Museums', 'is_active' => false, 'sort_order' => 2])
            ->assertOk()->assertJsonPath('data.is_active', false);
        $this->getJson('/api/v1/admin/attraction-categories?q=Museums&is_active=0&per_page=1')->assertOk()->assertJsonCount(1, 'data');

        $this->postJson('/api/v1/admin/attractions', ['name' => 'Invalid', 'city_id' => 999999, 'attraction_category_id' => 999999, 'slug' => 'invalid', 'content' => '<p>x</p>'])
            ->assertUnprocessable()->assertJsonValidationErrors(['city_id', 'attraction_category_id']);

        $id = $this->postJson('/api/v1/admin/attractions', [
            'name' => 'Museum One',
            'city_id' => $city->id,
            'attraction_category_id' => $categoryId,
            'slug' => 'museum-one',
            'content' => '<p>One</p>',
        ])->assertCreated()->assertJsonPath('data.category.id', $categoryId)->json('data.id');

        $this->deleteJson('/api/v1/admin/attraction-categories/'.$categoryId)->assertStatus(409);
        $this->patchJson('/api/v1/admin/attractions/'.$id, ['name' => 'Museum Two', 'is_active' => false])->assertOk()->assertJsonPath('data.is_active', false);
        $this->getJson('/api/v1/admin/attractions?q=Two&city_id='.$city->id.'&attraction_category_id='.$categoryId.'&is_active=0&per_page=1')
            ->assertOk()->assertJsonPath('data.0.id', $id)->assertJsonStructure(['data', 'links', 'meta']);
        $this->getJson('/api/v1/admin/attractions/'.$id)->assertOk()->assertJsonPath('data.city.id', $city->id);
        $this->deleteJson('/api/v1/admin/attractions/'.$id)->assertOk();
        $this->deleteJson('/api/v1/admin/attraction-categories/'.$categoryId)->assertOk();
    }
}