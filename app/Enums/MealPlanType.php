<?php

namespace App\Enums;

enum MealPlanType: string
{
    case Breakfast = 'breakfast';
    case BreakfastLunch = 'breakfast_lunch';
    case FullBoard = 'full_board';
    case RoomOnly = 'room_only';
    case HalfBoard = 'half_board';
    case AllInclusive = 'all_inclusive';

    public function label(): string
    {
        return match ($this) {
            self::Breakfast => 'با صبحانه',
            self::BreakfastLunch => 'با صبحانه و ناهار',
            self::FullBoard => 'با سه وعده غذایی',
            self::RoomOnly => 'بدون وعده غذایی',
            self::HalfBoard => 'نیم‌برد',
            self::AllInclusive => 'آل اینکلوسیو',
        };
    }

    /** @return array<int, array{value: string, label: string}> */
    public static function options(): array
    {
        return array_map(static fn (self $type): array => ['value' => $type->value, 'label' => $type->label()], self::cases());
    }
}
