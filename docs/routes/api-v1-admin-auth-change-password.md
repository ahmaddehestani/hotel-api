# تغییر گذرواژه مدیر اصلی

- روش: PATCH
- مسیر: `/api/v1/admin/auth/change-password`
- دسترسی: Bearer Sanctum، نقش admin و نشانگر حساب اصلی Seeder؛ حداکثر ۵ درخواست در دقیقه.
- ورودی: JSON با فیلدهای اجباری current_password، password و password_confirmation. رمز جدید حداقل ۱۲ نویسه (سیاست قوی‌تر فعلی)، حداکثر ۷۲ بایت UTF-8، متفاوت از قبلی و دارای تأیید مطابق است.
- رمز فعلی نامعتبر، رمز جدید نامعتبر یا یکسان و عدم تطابق تأیید: 422 با errors استاندارد. 401 برای نبود/ابطال توکن، 403 حساب غیرمجاز، 429 محدودیت درخواست.
- تغییر رمز و ابطال تمام توکن‌های همان حساب (شامل توکن جاری) در یک تراکنش است. برای ادامه ورود مجدد ضروری است. API صرفاً Bearer است و نشست مبتنی بر Cookie را نمی‌پذیرد.

نمونه صرفاً آزمایشی:

```json
{"current_password":"ExampleCurrentPassword","password":"ExampleNewPassword123!","password_confirmation":"ExampleNewPassword123!"}
```

پاسخ 200:

```json
{"data":[],"message":"Password changed successfully."}
```

هیچ رمز یا hash در پاسخ وجود ندارد. بازیابی رمز، ثبت‌نام و OTP خارج از محدوده‌اند.
