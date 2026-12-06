<?php

namespace App\Enums;

use App\Models\City;
use App\Models\Hotel;
use App\Models\Landing;
use App\Models\Province;
use Illuminate\Database\Eloquent\Model;

enum FaqScope: string
{
    case Hotel = 'hotel';
    case Article = 'article';
    case Landing = 'landing';
    case City = 'city';
    case Province = 'province';
    case Site = 'site';

    public function ownerModel(): ?string
    {
        return match ($this) {
            self::Hotel => Hotel::class,
            self::Landing => Landing::class,
            self::City => City::class,
            self::Province => Province::class,
            self::Article, self::Site => null,
        };
    }

    public static function forOwner(Model|string $owner): self
    {
        $class = $owner instanceof Model ? $owner::class : $owner;

        return match ($class) {
            Hotel::class => self::Hotel,
            Landing::class => self::Landing,
            City::class => self::City,
            Province::class => self::Province,
            default => throw new \InvalidArgumentException('Unsupported FAQ owner model.'),
        };
    }
}
