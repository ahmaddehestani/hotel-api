# ویرایش و moderation نظر مقاله

- **Route name:** `api.v1.admin.article-reviews.update`
- **روش و مسیر:** `PATCH /api/v1/admin/article-reviews/{review}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@update`
- **ورودی:** `author_name`, `rating`, `body`, `status` و `manager_reply`; موبایل/ایمیل در قواعد پذیرفته‌شده نیستند.
- **پاسخ موفق:** AdminArticleReviewResource؛ reply برابر null آن را حذف می‌کند.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
