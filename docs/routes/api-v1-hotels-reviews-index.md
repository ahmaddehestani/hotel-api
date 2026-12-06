# api.v1.hotels.reviews.index

**روش:** `GET / HEAD`
**URI:** `/api/v1/hotels/{hotel:slug}/reviews`
**نام route:** `api.v1.hotels.reviews.index`
**احراز هویت:** عمومی.

## رفتار

فهرست صفحه‌بندی‌شدهٔ نظرهای `approved` برای هتل فعال و منتشرشده. ترتیب پیش‌فرض جدیدترین به قدیمی‌ترین و سپس شناسهٔ نزولی است. فیلتر `rating` و sortهای `newest`, `rating_asc`, `rating_desc` پشتیبانی می‌شوند. خروجی فقط `id`, `author_name`, `rating`, `body`, `manager_reply`, `created_at` دارد؛ موبایل و ایمیل برگردانده نمی‌شوند.

## ورودی

Path: `hotel:slug`; query: `page`, `per_page` (پیش‌فرض ۲۰ و سقف ۵۰)، `rating` (۱ تا ۵)، `sort`.

## پاسخ و خطا

JSON صفحه‌بندی‌شده با Resource عمومی؛ `404` برای هتل غیرفعال یا منتشرنشده، `422` برای ورودی نامعتبر و `429` برای محدودیت درخواست.
