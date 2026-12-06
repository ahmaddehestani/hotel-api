<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SlugReservationService
{
    private const TABLES = ['hotel' => 'hotels', 'city' => 'cities', 'province' => 'provinces', 'article' => 'articles', 'landing' => 'landings', 'attraction' => 'attractions'];
    public function create(string $scope, string $modelClass, array $data): Model
    {
        return DB::transaction(function () use ($scope, $modelClass, $data): Model {
            $this->lock($scope);
            $this->assertAvailable($scope, $data['slug']);
            $owner = $modelClass::query()->create($data);
            DB::table('slug_reservations')->insert(['scope' => $scope, 'slug' => $owner->slug, 'owner_id' => $owner->getKey()]);
            return $owner;
        }, 3);
    }

    public function update(string $scope, Model $owner, array $data): Model
    {
        return DB::transaction(function () use ($scope, $owner, $data): Model {
            $this->lock($scope);
            $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
            if (isset($data['slug']) && $data['slug'] !== $owner->slug) {
                $this->assertAvailable($scope, $owner->slug, (int) $owner->getKey());
                DB::table('slug_reservations')->insertOrIgnore(['scope' => $scope, 'slug' => $owner->slug, 'owner_id' => $owner->getKey()]);
                $this->assertAvailable($scope, $data['slug'], (int) $owner->getKey());
                $historical = DB::table($scope.'_slug_histories')->where('slug', $owner->slug)->first();
                if ($historical && (int) $historical->{$scope.'_id'} !== (int) $owner->getKey()) {
                    throw ValidationException::withMessages(['slug' => 'This slug is already reserved.']);
                }
                if (! $historical) DB::table($scope.'_slug_histories')->insert([$scope.'_id' => $owner->getKey(), 'slug' => $owner->slug, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('slug_reservations')->insertOrIgnore(['scope' => $scope, 'slug' => $data['slug'], 'owner_id' => $owner->getKey()]);
            }
            $owner->update($data);
            return $owner->refresh();
        }, 3);
    }

    private function lock(string $scope): void
    {
        if (! DB::table('slug_namespace_locks')->where('scope', $scope)->lockForUpdate()->first()) {
            throw new \RuntimeException('Slug namespace is not initialized.');
        }
    }

    private function assertAvailable(string $scope, string $slug, ?int $ownerId = null): void
    {
        $table = self::TABLES[$scope] ?? throw new \InvalidArgumentException('Invalid slug scope.');
        $current = DB::table($table)->where('slug', $slug)->first(['id']);
        $history = DB::table($scope.'_slug_histories')->where('slug', $slug)->first([$scope.'_id']);
        if (($current && (int) $current->id !== $ownerId) || ($history && (int) $history->{$scope.'_id'} !== $ownerId)) {
            throw ValidationException::withMessages(['slug' => 'This slug is already reserved.']);
        }
        $reservation = DB::table('slug_reservations')->where('scope', $scope)->where('slug', $slug)->first();
        if ($reservation && (int) $reservation->owner_id !== $ownerId) {
            throw ValidationException::withMessages(['slug' => 'This slug is already reserved.']);
        }
    }
}
