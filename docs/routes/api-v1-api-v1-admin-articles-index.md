# فهرست مدیریتی مقاله

- **Route name:** `api.v1.admin.articles.index`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/articles`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@index`
- **ورودی:** `page`, `per_page`, `q`, `article_category_id`, `is_active`, `is_published`, `is_featured_homepage`.
- **پاسخ موفق:** صفحه‌بندی AdminArticleResource شامل محتوای مدیریتی و انتخاب‌های موجود.
- **خطاها:** HTTP 401، 403، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
