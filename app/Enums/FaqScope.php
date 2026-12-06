<?php

namespace App\Enums;

use App\Models\City;
use App\Models\Article;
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
            self::Article => Article::class,
            self::Landing => Landing::class,
            self::City => City::class,
            self::Province => Province::class,
            self::Site => null,
        };
    }

    public static function forOwner(Model|string $owner): self
    {
        $class = $owner instanceof Model ? $owner::class : $owner;

        return match ($class) {
            Hotel::class => self::Hotel,
            Article::class => self::Article,
            Landing::class => self::Landing,
            City::class => self::City,
            Province::class => self::Province,
            default => throw new \InvalidArgumentException('Unsupported FAQ owner model.'),
        };
    }
}
