<?php

namespace Tests\Feature;

use App\Enums\FaqScope;
use App\Models\City;
use App\Models\FaqBankItem;
use App\Models\Hotel;
use App\Models\Province;
use App\Services\FaqService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class FaqApiTest extends DomainApiTestCase
{
    public function test_admin_manages_bank_questions_for_all_six_scopes_and_rejects_unknown_scope(): void
    {
        $this->signInAsAdmin();

        foreach (['hotel', 'article', 'landing', 'city', 'province', 'site'] as $scope) {
            $created = $this->postJson('/api/v1/admin/faq-bank/'.$scope.'/items', [
                'question' => 'Question '.$scope,
                'answer' => "Answer 😀\nSecond line",
                'sort_order' => 3,
            ])->assertCreated()->assertJsonPath('data.scope', $scope)->assertJsonPath('data.sort_order', 3);

            $id = $created->json('data.id');
            $this->patchJson('/api/v1/admin/faq-bank/'.$scope.'/items/'.$id, ['is_active' => false])
                ->assertOk()->assertJsonPath('data.is_active', false);
            $this->getJson('/api/v1/admin/faq-bank/'.$scope.'/items/'.$id)->assertOk();
            $this->deleteJson('/api/v1/admin/faq-bank/'.$scope.'/items/'.$id)->assertOk();
        }

        $this->getJson('/api/v1/admin/faq-bank/attraction/items')->assertNotFound();
        $this->postJson('/api/v1/admin/faq-bank/hotel/items', ['question' => '<b>Q</b>', 'answer' => 'A'])
            ->assertUnprocessable();
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->getJson('/api/v1/admin/faq-bank/hotel/items')->assertUnauthorized();

        $user = \App\Models\User::query()->create(['name' => 'Regular user', 'email' => 'regular@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/faq-bank/hotel/items')->assertForbidden();
    }

    public function test_assignment_rejects_wrong_scope_and_duplicates_without_changing_existing_set(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $hotelQuestion = $this->createBankItem('hotel', 'Hotel question');
        $cityQuestion = $this->createBankItem('city', 'City question');

        $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$hotelQuestion->id]])
            ->assertOk();
        $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$cityQuestion->id]])
            ->assertUnprocessable();
        $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$hotelQuestion->id, $hotelQuestion->id]])
            ->assertUnprocessable();

        $this->assertDatabaseHas('faq_assignments', [
            'faq_bank_item_id' => $hotelQuestion->id,
            'owner_type' => 'hotel',
            'owner_id' => $hotel->id,
        ]);
        $this->assertDatabaseMissing('faq_assignments', ['faq_bank_item_id' => $cityQuestion->id]);
    }

    public function test_assignment_replacement_rolls_back_if_insert_fails(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $old = $this->createBankItem('hotel', 'Old question');
        $new = $this->createBankItem('hotel', 'New question');
        $service = app(FaqService::class);
        $service->replaceBankItems(FaqScope::Hotel, (int) $hotel->id, [(int) $old->id]);
        $this->skipUnlessSqlite();
        DB::unprepared("CREATE TRIGGER fail_faq_assignment_insert BEFORE INSERT ON faq_assignments BEGIN SELECT RAISE(FAIL, 'injected test failure'); END");

        try {
            $service->replaceBankItems(FaqScope::Hotel, (int) $hotel->id, [(int) $new->id]);
            self::fail('Expected the assignment insert trigger to fail.');
        } catch (QueryException) {
            $this->assertDatabaseHas('faq_assignments', ['faq_bank_item_id' => $old->id, 'owner_id' => $hotel->id]);
            $this->assertDatabaseMissing('faq_assignments', ['faq_bank_item_id' => $new->id, 'owner_id' => $hotel->id]);
        } finally {
            DB::unprepared('DROP TRIGGER IF EXISTS fail_faq_assignment_insert');
        }
    }

    public function test_edit_deactivate_and_delete_of_master_questions_propagates_to_every_assigned_page(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $firstHotel = $this->createHotel($city);
        $secondHotel = $this->createHotel($city);
        $master = $this->createBankItem('hotel', 'Original question', 'Original answer');
        foreach ([$firstHotel, $secondHotel] as $hotel) {
            $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$master->id]])->assertOk();
        }

        $this->patchJson('/api/v1/admin/faq-bank/hotel/items/'.$master->id, ['question' => 'Updated question', 'answer' => 'Updated answer'])->assertOk();
        foreach ([$firstHotel, $secondHotel] as $hotel) {
            $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertJsonPath('data.faqs.0.question', 'Updated question');
        }

        $this->patchJson('/api/v1/admin/faq-bank/hotel/items/'.$master->id, ['is_active' => false])->assertOk();
        $this->getJson('/api/v1/hotels/'.$firstHotel->slug)->assertJsonPath('data.faqs', []);
        $this->deleteJson('/api/v1/admin/faq-bank/hotel/items/'.$master->id)->assertOk();
        $this->assertDatabaseMissing('faq_assignments', ['faq_bank_item_id' => $master->id]);
    }

    public function test_public_faqs_are_mother_first_then_custom_with_stable_sorting_and_empty_array(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $laterMaster = $this->createBankItem('hotel', 'Master later', 'A', true, 20);
        $firstMaster = $this->createBankItem('hotel', 'Master first', 'A', true, 1);
        $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$laterMaster->id, $firstMaster->id]])->assertOk();
        $this->postJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom', ['question' => 'Custom first', 'answer' => 'A', 'sort_order' => 1])->assertCreated();
        $this->postJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom', ['question' => 'Custom later', 'answer' => 'A', 'sort_order' => 2])->assertCreated();

        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonPath('data.faqs.0.question', 'Master first')
            ->assertJsonPath('data.faqs.1.question', 'Master later')
            ->assertJsonPath('data.faqs.2.question', 'Custom first')
            ->assertJsonPath('data.faqs.3.question', 'Custom later');

        $noFaqHotel = $this->createHotel($city);
        $this->getJson('/api/v1/hotels/'.$noFaqHotel->slug)->assertJsonPath('data.faqs', []);
    }

    public function test_custom_faq_crud_is_owner_scoped_and_has_no_small_per_page_cap(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $created = $this->postJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom', [
            'question' => 'Emoji 😀', 'answer' => "Line one\nLine two",
        ])->assertCreated()->assertJsonPath('data.question', 'Emoji 😀')->assertJsonPath('data.answer', "Line one\nLine two");

        $faqId = $created->json('data.id');
        $this->patchJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom/'.$faqId, ['sort_order' => 9, 'is_active' => false])
            ->assertOk()->assertJsonPath('data.sort_order', 9)->assertJsonPath('data.is_active', false);
        $this->patchJson('/api/v1/admin/faqs/hotel/'.$otherHotel->id.'/custom/'.$faqId, ['question' => 'Wrong owner'])
            ->assertNotFound();
        for ($i = 0; $i < 25; $i++) {
            $this->postJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom', ['question' => 'Q '.$i, 'answer' => 'A'])->assertCreated();
        }
        $this->deleteJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/custom/'.$faqId)->assertOk();
        $this->assertDatabaseMissing('custom_faqs', ['id' => $faqId]);
        $this->assertSame(25, $hotel->customFaqs()->count());
    }

    public function test_site_owner_is_fixed_and_articles_or_landings_cannot_be_assigned_before_models_exist(): void
    {
        $this->signInAsAdmin();
        $siteMaster = $this->createBankItem('site', 'Site question');
        $this->putJson('/api/v1/admin/faqs/site/bank-items', ['faq_bank_item_ids' => [$siteMaster->id]])->assertOk();
        $this->postJson('/api/v1/admin/faqs/site/custom', ['question' => 'Site custom', 'answer' => 'Answer'])->assertCreated();
        $this->getJson('/api/v1/faqs')->assertOk()->assertJsonPath('data.0.question', 'Site question')->assertJsonPath('data.1.question', 'Site custom');
        $this->getJson('/api/v1/admin/faqs/site')->assertOk()->assertJsonCount(1, 'data.bank_items')->assertJsonCount(1, 'data.custom_items');

        $this->getJson('/api/v1/admin/faqs/article/1')->assertNotFound();
        $this->getJson('/api/v1/admin/faqs/landing/1')->assertNotFound();
        $this->getJson('/api/v1/admin/faqs/attraction/1')->assertNotFound();
        $this->getJson('/api/v1/faqs')->assertJsonMissingPath('data.0.owner_type');
    }

    public function test_city_province_and_hotel_details_include_their_own_active_faqs(): void
    {
        $this->signInAsAdmin();
        $province = Province::query()->create(['name' => 'FAQ Province', 'slug' => 'faq-province']);
        $city = $this->createCity(['province_id' => $province->id]);
        $hotel = $this->createHotel($city);
        $provinceQuestion = $this->createBankItem('province', 'Province FAQ');
        $cityQuestion = $this->createBankItem('city', 'City FAQ');
        $hotelQuestion = $this->createBankItem('hotel', 'Hotel FAQ');
        $this->putJson('/api/v1/admin/faqs/province/'.$province->id.'/bank-items', ['faq_bank_item_ids' => [$provinceQuestion->id]])->assertOk();
        $this->putJson('/api/v1/admin/faqs/city/'.$city->id.'/bank-items', ['faq_bank_item_ids' => [$cityQuestion->id]])->assertOk();
        $this->putJson('/api/v1/admin/faqs/hotel/'.$hotel->id.'/bank-items', ['faq_bank_item_ids' => [$hotelQuestion->id]])->assertOk();

        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertJsonPath('data.faqs.0.question', 'Hotel FAQ');
        $this->getJson('/api/v1/cities/'.$city->slug)->assertJsonPath('data.faqs.0.question', 'City FAQ');
        $this->getJson('/api/v1/provinces/'.$province->slug)->assertOk()->assertJsonPath('data.faqs.0.question', 'Province FAQ');
    }

    public function test_inactive_or_unpublished_hotel_faqs_are_not_publicly_reachable(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $hotel->update(['is_active' => false]);

        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertNotFound();

        $hotel->update(['is_active' => true, 'is_published' => false]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertNotFound();
    }

    public function test_deleting_city_or_province_cleans_assignments_and_custom_questions(): void
    {
        $this->signInAsAdmin();
        $province = Province::query()->create(['name' => 'Delete Province', 'slug' => 'delete-province']);
        $city = $this->createCity(['province_id' => $province->id]);
        $provinceItem = $this->createBankItem('province', 'Province question');
        $cityItem = $this->createBankItem('city', 'City question');
        $this->putJson('/api/v1/admin/faqs/province/'.$province->id.'/bank-items', ['faq_bank_item_ids' => [$provinceItem->id]])->assertOk();
        $this->putJson('/api/v1/admin/faqs/city/'.$city->id.'/bank-items', ['faq_bank_item_ids' => [$cityItem->id]])->assertOk();
        $this->postJson('/api/v1/admin/faqs/city/'.$city->id.'/custom', ['question' => 'Custom city', 'answer' => 'A'])->assertCreated();

        $this->deleteJson('/api/v1/admin/cities/'.$city->id)->assertOk();
        $this->assertDatabaseMissing('faq_assignments', ['owner_type' => 'city', 'owner_id' => $city->id]);
        $this->assertDatabaseMissing('custom_faqs', ['owner_type' => 'city', 'owner_id' => $city->id]);
        $this->deleteJson('/api/v1/admin/provinces/'.$province->id)->assertOk();
        $this->assertDatabaseMissing('faq_assignments', ['owner_type' => 'province', 'owner_id' => $province->id]);
    }

    public function test_plain_text_validation_rejects_html_but_preserves_unicode_and_newlines(): void
    {
        $this->signInAsAdmin();
        $this->postJson('/api/v1/admin/faq-bank/site/items', ['question' => '<script>alert(1)</script>', 'answer' => 'No'])
            ->assertUnprocessable();
        $created = $this->postJson('/api/v1/admin/faq-bank/site/items', [
            'question' => 'سؤال 😀', 'answer' => "خط اول\nخط دوم",
        ])->assertCreated();
        $this->assertSame("خط اول\nخط دوم", $created->json('data.answer'));
    }

    private function createBankItem(string $scope, string $question, string $answer = 'Answer', bool $active = true, int $order = 0): FaqBankItem
    {
        return FaqBankItem::query()->create([
            'scope' => FaqScope::from($scope), 'question' => $question, 'answer' => $answer,
            'is_active' => $active, 'sort_order' => $order,
        ]);
    }
}
