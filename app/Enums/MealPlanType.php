<?php

namespace App\Enums;

enum MealPlanType: string
{
    case RoomOnly = 'room_only';
    case Breakfast = 'breakfast';
    case HalfBoard = 'half_board';
    case FullBoard = 'full_board';
    case AllInclusive = 'all_inclusive';

    public function label(): string
    {
        return match ($this) {
            self::RoomOnly => 'بدون وعده', self::Breakfast => 'صبحانه', self::HalfBoard => 'نیم‌برد',
            self::FullBoard => 'فول‌برد', self::AllInclusive => 'آل اینکلوسیو',
        };
    }

    /** @return array<int, array{value: string, label: string}> */
    public static function options(): array
    {
        return array_map(static fn (self $type): array => ['value' => $type->value, 'label' => $type->label()], self::cases());
    }
}
