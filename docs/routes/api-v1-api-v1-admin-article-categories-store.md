# ایجاد دسته‌بندی مقاله

- **Route name:** `api.v1.admin.article-categories.store`
- **روش و مسیر:** `POST /api/v1/admin/article-categories`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleCategoryController@store`
- **ورودی:** `name`, `slug`; `is_active` و `sort_order` اختیاری.
- **پاسخ موفق:** ArticleCategoryResource، HTTP 201.
- **خطاها:** HTTP 401، 403، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
