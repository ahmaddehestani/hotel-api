# آپلود پوستر ویدیوی معرفی هتل

- روش و مسیر: `POST /api/v1/admin/hotels/{hotel}/intro-video-poster`
- دسترسی: Bearer Token با Sanctum و نقش `admin`.
- درخواست: `multipart/form-data` با فیلد اجباری `file`.
- فقط JPEG (jpg/jpeg)، PNG و WebP با MIME و محتوای تصویری معتبر، حداکثر ۴ MiB (۴٬۱۹۴٬۳۰۴ بایت).
- مجموعهٔ `intro_video_poster` اختیاری است و فقط در صورت وجود ویدیوی معرفی همان هتل قابل ثبت است؛ در غیر این صورت 422 با خطای `file` برمی‌گردد. تغییر پوستر بر ویدیو و تصویر شاخص اثر ندارد. در صورت موفقیت، پوستر قبلی جایگزین می‌شود و در صورت شکست آپلود قبلی باقی می‌ماند.
- پاسخ 201 با `data` از نوع MediaResource و `message`. خطاهای 401، 403، 404، 422 و 429 طبق قرارداد مرکزی.
- نمونه:

```json
{"data":{"id":12,"name":"poster","mime_type":"image/jpeg","size":10240,"url":"https://example.test/storage/12/example.jpg"},"message":"Media uploaded successfully."}
```
