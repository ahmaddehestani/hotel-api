# ویدیوی معرفی هتل

- روش و مسیر: `POST /api/v1/admin/hotels/{hotel}/intro-video`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- Media Library: مجموعهٔ `intro_video`، تک‌فایلی و جدا از گالری دسته‌بندی‌شده.
- ورودی: multipart/form-data با فیلد اجباری `file`; نوع واقعی از بایت‌ها تشخیص داده و پسوند با آن تطبیق داده می‌شود. در جایگزینی، فایل قبلی تا ذخیره موفق فایل جدید حفظ می‌شود.
- فایل مجاز: MP4، WebM و ویدیوی OGG با MIME/container معتبر؛ Theora برای OGG لازم است؛ حداکثر ۱۰ MiB. OGG صوتی رد می‌شود.
- پاسخ موفق: HTTP 201 و MediaResource با id، name، mime_type، size، url.
- خطاها: HTTP 401، 403، 404 یا 422. فایل ردشده در Storage ثبت نمی‌شود.
- handler: PresentationMediaController؛ اعتبارسنجی مشترک ValidMediaUpload.

- ثبت موفق ویدیوی جدید، پوستر قبلی `intro_video_poster` همان هتل را پاک می‌کند. شکست جایگزینی، ویدیو و پوستر قبلی را حفظ می‌کند.
