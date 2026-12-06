<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class HotelReviewApiTest extends DomainApiTestCase
{
    public function test_public_reviews_and_average_include_approved_reviews_only(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $approvedReview = $this->createReview($hotel, [
            'author_name' => 'Approved Reviewer',
            'rating' => 4,
            'is_approved' => true,
            'manager_reply' => 'Thank you',
        ]);
        $this->createReview($hotel, [
            'author_name' => 'Pending Reviewer',
            'rating' => 1,
            'is_approved' => false,
        ]);

        $this->getJson('/api/v1/hotels/'.$hotel->slug.'/reviews')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.author_name', 'Approved Reviewer')
            ->assertJsonPath('data.0.manager_reply', 'Thank you')
            ->assertJsonPath('data.0.id', $approvedReview->getKey())
            ->assertJsonMissingPath('data.0.mobile')
            ->assertJsonMissingPath('data.0.email')
            ->assertJsonMissing(['author_name' => 'Pending Reviewer']);

        $this->getJson('/api/v1/hotels/'.$hotel->slug)
            ->assertOk()
            ->assertJsonPath('data.average_rating', 4);

        $this->assertNotNull($approvedReview->getKey());
    }

    public function test_admin_can_filter_moderate_and_reply_to_reviews(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $approved = $this->createReview($hotel, ['is_approved' => true]);
        $pending = $this->createReview($hotel, ['is_approved' => false]);

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews?status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pending->getKey());

        $response = $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews/'.$pending->getKey(), [
            'status' => 'approved',
            'manager_reply' => 'We appreciate your feedback.',
        ])->assertOk()
            ->assertJsonPath('data.status', 'approved')
            ->assertJsonPath('data.manager_reply', 'We appreciate your feedback.');

        $this->assertNotNull($response->json('data.manager_replied_at'));
        $this->getJson('/api/v1/hotels/'.$hotel->slug.'/reviews')->assertJsonCount(2, 'data');

        $this->assertDatabaseHas('hotel_reviews', [
            'id' => $approved->getKey(),
            'is_approved' => true,
        ]);
    }

    public function test_review_moderation_is_scoped_to_its_hotel(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $review = $this->createReview($otherHotel, ['is_approved' => false]);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews/'.$review->getKey(), [
            'status' => 'approved',
        ])->assertNotFound();
    }

    public function test_guest_submission_is_pending_and_never_exposes_contact_details(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $response = $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', [
            'author_name' => 'Guest Reviewer',
            'mobile' => '+31612345678',
            'email' => 'guest@example.test',
            'rating' => 5,
            'body' => "Great stay 😊\nWould visit again.",
            'status' => 'approved',
            'is_approved' => true,
        ])->assertCreated()
            ->assertJsonPath('data.author_name', 'Guest Reviewer')
            ->assertJsonPath('data.body', "Great stay 😊\nWould visit again.")
            ->assertJsonMissingPath('data.mobile')
            ->assertJsonMissingPath('data.email');

        $this->assertDatabaseHas('hotel_reviews', [
            'id' => $response->json('data.id'),
            'status' => 'pending',
            'is_approved' => false,
            'mobile' => '+31612345678',
            'email' => 'guest@example.test',
        ]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug.'/reviews')->assertJsonCount(0, 'data');
    }

    public function test_mobile_hotel_deduplication_survives_review_deletion_and_expires(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $payload = ['author_name' => 'Guest Reviewer', 'mobile' => '+31612345678', 'rating' => 4, 'body' => 'A useful review.'];
        $created = $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertCreated();
        $this->signInAsAdmin();
        $this->deleteJson('/api/v1/admin/hotel-reviews/'.$created->json('data.id'))->assertOk();
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertUnprocessable();

        $this->travel(25)->hours();
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertCreated();
    }

    public function test_guest_review_validates_e164_and_rejects_html(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $payload = ['author_name' => 'Guest Reviewer', 'mobile' => '0612345678', 'rating' => 4, 'body' => 'A useful review.'];
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertUnprocessable();
        $payload['mobile'] = '+31612345678';
        $payload['body'] = '<script>alert(1)</script>';
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertUnprocessable();
    }

    public function test_ip_submission_limit_is_three_per_hour_by_default(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        for ($i = 1; $i <= 3; $i++) {
            $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', [
                'author_name' => 'Guest Reviewer', 'mobile' => '+3161234567'.$i,
                'rating' => 4, 'body' => 'A useful review.',
            ])->assertCreated();
        }
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', [
            'author_name' => 'Guest Reviewer', 'mobile' => '+31612345679',
            'rating' => 4, 'body' => 'A useful review.',
        ])->assertStatus(429);
        $this->assertDatabaseCount('review_submission_rate_limits', 1);
        $this->assertDatabaseMissing('review_submission_rate_limits', ['key_hash' => '127.0.0.1']);
    }

    public function test_global_admin_review_filters_and_delete_leave_deduplication_claim(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $created = $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', [
            'author_name' => 'Guest Reviewer', 'mobile' => '+31612345678',
            'email' => 'private@example.test', 'rating' => 4, 'body' => 'A useful review.',
        ])->assertCreated();
        $reviewId = $created->json('data.id');
        $this->signInAsAdmin();

        $this->getJson('/api/v1/admin/hotel-reviews?mobile=%2B31612345678')
            ->assertOk()->assertJsonPath('data.0.id', $reviewId)
            ->assertJsonPath('data.0.email', 'private@example.test');
        $this->getJson('/api/v1/admin/hotel-reviews/'.$reviewId)->assertOk();
        $this->deleteJson('/api/v1/admin/hotel-reviews/'.$reviewId)->assertOk();
        $this->assertDatabaseMissing('hotel_reviews', ['id' => $reviewId]);
        $this->assertDatabaseCount('review_submission_claims', 1);
    }
}
