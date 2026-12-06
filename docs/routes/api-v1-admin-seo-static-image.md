# تصویر OG صفحه ثابت

`POST /api/v1/admin/seo/static-pages/{key}/og-image` با فایل `file` تصویر صفحه ثابت را جایگزین می‌کند. `DELETE` همان مسیر تصویر اختصاصی را حذف می‌کند. هر دو مسیر Sanctum و نقش admin می‌خواهند. فرمت و حجم فایل با ValidMediaUpload بررسی می‌شود؛ رسانه در collection مستقل متعلق به همان صفحه است. حذف override متنی تصویر شاخص موجودیت‌های دیگر را حذف نمی‌کند.

مقدار null یا رشته خالی برای متن به fallback منجر می‌شود؛ `is_indexable` و `is_followable` مستقل و در نبود override هر دو true هستند. در صورت نبود مقدار صفحه ثابت، fallback متنی null است. حذف SQL مستقیم شش جدول مالک با Trigger پشتیبانی می‌شود. در MySQL، Trigger هنگام حذف آبشاری ناشی از foreign key اجرا نمی‌شود و پاک‌سازی چنین حذف‌هایی تضمین نشده است.
