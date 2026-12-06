# ایجاد مقاله

- **Route name:** `api.v1.admin.articles.store`
- **روش و مسیر:** `POST /api/v1/admin/articles`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@store`
- **ورودی:** `article_category_id`, `title`, `slug`, `content`; نویسنده در صورت حذف از مدیر احرازشده گرفته می‌شود؛ `excerpt`, وضعیت انتشار و انتخاب homepage اختیاری‌اند.
- **پاسخ موفق:** AdminArticleResource، HTTP 201؛ محتوای HTML پاک‌سازی می‌شود.
- **خطاها:** HTTP 401، 403، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
