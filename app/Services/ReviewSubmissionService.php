<?php

namespace App\Services;

use App\Enums\ReviewStatus;
use App\Models\Hotel;
use App\Models\HotelReview;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Illuminate\Validation\ValidationException;
use Closure;

class ReviewSubmissionService
{
    public function submitHotelReview(Hotel $hotel, array $data, string $ip): HotelReview
    {
        return $this->submitWithGuards('hotel', (int) $hotel->getKey(), $data['mobile'], $ip, function () use ($hotel, $data): HotelReview {
            return $hotel->reviews()->create(array_merge($data, [
                'status' => ReviewStatus::Pending,
                'is_approved' => false,
            ]));
        });
    }

    /**
     * Share the small, atomic IP and mobile deduplication mechanism with future
     * reviewable types without introducing a generic review platform.
     */
    public function submitWithGuards(string $reviewableType, int $reviewableId, string $mobile, string $ip, Closure $create): mixed
    {
        return DB::transaction(function () use ($reviewableType, $reviewableId, $mobile, $ip, $create): mixed {
            $now = now();
            $windowMinutes = max(1, (int) config('reviews.submission_window_minutes', 60));
            $windowSeconds = $windowMinutes * 60;
            $windowStart = intdiv($now->timestamp, $windowSeconds) * $windowSeconds;
            $rateKey = $this->digest('ip|'.$ip.'|'.$windowStart);
            $expiresAt = Carbon::createFromTimestamp($windowStart + $windowSeconds);

            DB::table('review_submission_rate_limits')->insertOrIgnore([
                'key_hash' => $rateKey,
                'hits' => 0,
                'expires_at' => $expiresAt,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $rate = DB::table('review_submission_rate_limits')->where('key_hash', $rateKey)->lockForUpdate()->first();
            $limit = max(1, (int) config('reviews.submission_rate_limit', 3));
            if ($rate->hits >= $limit) {
                throw new TooManyRequestsHttpException(max(1, $now->diffInSeconds($expiresAt)), 'Review submission limit reached.');
            }
            DB::table('review_submission_rate_limits')->where('id', $rate->id)->increment('hits', 1, ['updated_at' => $now]);

            $claimHash = $this->digest('mobile|'.$reviewableType.'|'.$reviewableId.'|'.$mobile);
            $cooldownHours = max(1, (int) config('reviews.mobile_cooldown_hours', 24));
            $claimExpires = $now->copy()->addHours($cooldownHours);
            $claimInserted = DB::table('review_submission_claims')->insertOrIgnore([
                'reviewable_type' => $reviewableType,
                'reviewable_id' => $reviewableId,
                'mobile_hash' => $claimHash,
                'expires_at' => $claimExpires,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $claim = DB::table('review_submission_claims')
                ->where('reviewable_type', $reviewableType)
                ->where('reviewable_id', $reviewableId)
                ->where('mobile_hash', $claimHash)
                ->lockForUpdate()
                ->first();

            if (!$claimInserted && Carbon::parse($claim->expires_at)->isFuture()) {
                throw ValidationException::withMessages(['mobile' => ['A review cannot be submitted for this hotel with this mobile number yet.']]);
            }

            DB::table('review_submission_claims')->where('id', $claim->id)->update([
                'expires_at' => $claimExpires,
                'updated_at' => $now,
            ]);

            return $create();
        }, 3);
    }

    private function digest(string $value): string
    {
        $key = (string) config('app.key');
        if (str_starts_with($key, 'base64:')) {
            $key = (string) base64_decode(substr($key, 7), true);
        }
        if ($key === '') {
            throw new \RuntimeException('A valid application key is required for review submission hashes.');
        }

        return hash_hmac('sha256', $value, $key);
    }
}
