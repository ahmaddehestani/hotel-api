# حذف نظر مقاله

- **Route name:** `api.v1.admin.article-reviews.destroy`
- **روش و مسیر:** `DELETE /api/v1/admin/article-reviews/{review}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@destroy`
- **ورودی:** شناسهٔ نظر.
- **پاسخ موفق:** data خالی؛ claim ضدتکرار ۲۴ساعته برای جلوگیری از ارسال دوباره حفظ می‌شود.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
