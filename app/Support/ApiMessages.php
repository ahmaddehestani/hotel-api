<?php

namespace App\Support;

final class ApiMessages
{
    public static function error(int $status): string
    {
        return match ($status) {
            400 => 'درخواست نامعتبر است.',
            401 => 'برای دسترسی ابتدا وارد حساب کاربری شوید.',
            403 => 'شما مجوز دسترسی به این بخش را ندارید.',
            404 => 'مورد درخواستی یافت نشد.',
            405 => 'روش درخواست مجاز نیست.',
            409 => 'درخواست با وضعیت فعلی تداخل دارد.',
            413 => 'حجم درخواست بیش از حد مجاز است.',
            415 => 'نوع رسانه پشتیبانی نمی‌شود.',
            419 => 'اعتبار نشست پایان یافته است.',
            422 => 'اطلاعات واردشده معتبر نیست.',
            429 => 'تعداد درخواست‌ها بیش از حد مجاز است. کمی بعد دوباره تلاش کنید.',
            500 => 'خطای غیرمنتظره‌ای رخ داده است.',
            503 => 'سرویس موقتاً در دسترس نیست.',
            default => $status >= 500 ? 'خطای غیرمنتظره‌ای رخ داده است.' : 'درخواست قابل انجام نیست.',
        };
    }

    public static function success(string $message): string
    {
        return self::isPersian($message) ? $message : 'عملیات با موفقیت انجام شد.';
    }

    public static function validation(array $errors): array
    {
        return array_map(static fn (array $messages): array => array_map(
            static fn (string $message): string => self::isPersian($message)
                ? $message
                : 'مقدار واردشده معتبر نیست.',
            $messages
        ), $errors);
    }

    public static function isPersian(string $message): bool
    {
        return preg_match('/\\p{Arabic}/u', $message) === 1;
    }
}
