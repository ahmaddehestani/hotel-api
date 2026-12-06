# api.v1.hotels.reviews.store

**روش:** `POST`  
**URI:** `/api/v1/hotels/{hotel:slug}/reviews`  
**نام route:** `api.v1.hotels.reviews.store`  
**احراز هویت:** عمومی؛ مهمان بدون عضویت.

## رفتار

برای هتل فعال و منتشرشده نظر جدید می‌سازد و همیشه با وضعیت `pending` آغاز می‌کند. پاسخ HTTP `201` است. این endpoint فیلد مدیریتی یا وضعیت را از درخواست نمی‌پذیرد. موبایل و ایمیل در پاسخ عمومی برگردانده نمی‌شوند.

## ورودی

JSON اجباری: `author_name` (۲ تا ۱۲۰ نویسه)، `mobile` با قالب E.164، `rating` عدد صحیح ۱ تا ۵، `body` متن ساده ۵ تا ۵۰۰۰ نویسه. `email` اختیاری و nullable است. Newline و emoji حفظ می‌شوند؛ HTML tag رد می‌شود.

هر موبایل برای هر هتل در پنجرهٔ ۲۴ساعته فقط یک ارسال موفق دارد، مستقل از وضعیت یا حذف نظر. هر IP در هر ساعت حداکثر سه ارسال معتبر دارد؛ سقف قابل تنظیم است. هیچ IP خامی در جدول کنترل ذخیره نمی‌شود.

## پاسخ و خطا

`201` با Resource عمومی شامل `id`, `author_name`, `rating`, `body`, `manager_reply`, `created_at`. خطاها: `404` هتل غیرقابل انتشار، `422` اعتبارسنجی/تکرار، `429` سقف IP.

## پیاده‌سازی و آزمون

**Handler:** `App\Http\Controllers\Api\V1\HotelReviewController@store`  
**Request/Service:** `StoreHotelReviewRequest`, `ReviewSubmissionService`  
**تست:** `HotelReviewApiTest`; اجرا در Phase 09 `NOT_RUN` است چون PHP/PHPUnit در محیط موجود نیست.
