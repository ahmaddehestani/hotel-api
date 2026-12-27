# فهرست مستند مستقل Routeهای API

برای مرور تعاملی از Swagger UI در `/api/documentation` یا OpenAPI JSON در `/docs` استفاده کنید؛ جزئیات هر endpoint همچنان در Markdown مستقل همین فهرست مرجع است. Snapshot تاریخی مبنا ۹۸ نام route و ۱۴۵ عملیات داشت. پس از Phase 11، سورس و آزمون Swagger انتظار ۱۷۷ نام route و ۲۶۲ عملیات HTTP را دارند (شامل `HEAD` و `PATCH`هایی که با `GET` و `PUT` هم‌نشین‌اند). این شمارش ایستا است؛ اجرای `SwaggerDocumentationTest` و تولید OpenAPI در این محیط انجام نشده است.

هر route ثبت‌شده یک صفحهٔ Markdown مستقل دارد. مسیرها از `php artisan route:list --path=api` استخراج شده‌اند. صفحهٔ هر endpoint روش، URI، احراز هویت، ورودی، handler و قالب خروجی را ثبت می‌کند. شرح envelope مشترک و نمونهٔ دقیق Resourceها در [`../API-CONVENTIONS.md`](../API-CONVENTIONS.md) است؛ فهرست کلی نیز در `../API.md` آمده است.

در بازبینی Phase 03، ۶۹ route API مستند بودند. با احتساب endpointهای مدیریت کاربر، بخش‌های وابسته به هتل و Phase 06 در Snapshot مبنا ۹۸ route `/api/v1` ثبت شده بود؛ Phase 08 دوازده، Phase 10 پنج و Phase 11 شانزده و Phase 12 بیست‌وهفت route نام‌گذاری‌شده افزوده‌اند. ۲۲ صفحهٔ مستقل تازه برای Phase 06 اضافه شده؛ routeهای شهر و هتل که قراردادشان گسترش یافته در صفحه‌های موجود اصلاح شده‌اند. قرارداد خطا برای `/api/*` JSON است. Routeهای داخلی Laravel، Sanctum، Ignition و scaffold که جزو قرارداد `/api/v1` نیستند در این فهرست منظور نشده‌اند. Migrationهای Phase 06 هنوز اجرا نشده‌اند.

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.admin.amenities.index` | `GET / HEAD` | `/api/v1/admin/amenities` | [api-v1-admin-amenities-index.md](api-v1-admin-amenities-index.md) |
| `api.v1.admin.amenities.store` | `POST` | `/api/v1/admin/amenities` | [api-v1-admin-amenities-store.md](api-v1-admin-amenities-store.md) |
| `api.v1.admin.amenities.show` | `GET / HEAD` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-show.md](api-v1-admin-amenities-show.md) |
| `api.v1.admin.amenities.update` | `PUT / PATCH` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-update.md](api-v1-admin-amenities-update.md) |
| `api.v1.admin.amenities.destroy` | `DELETE` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-destroy.md](api-v1-admin-amenities-destroy.md) |
| `api.v1.admin.amenity-categories.index` | `GET / HEAD` | `/api/v1/admin/amenity-categories` | [api-v1-admin-amenity-categories-index.md](api-v1-admin-amenity-categories-index.md) |
| `api.v1.admin.amenity-categories.store` | `POST` | `/api/v1/admin/amenity-categories` | [api-v1-admin-amenity-categories-store.md](api-v1-admin-amenity-categories-store.md) |
| `api.v1.admin.amenity-categories.show` | `GET / HEAD` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-show.md](api-v1-admin-amenity-categories-show.md) |
| `api.v1.admin.amenity-categories.update` | `PUT / PATCH` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-update.md](api-v1-admin-amenity-categories-update.md) |
| `api.v1.admin.amenity-categories.destroy` | `DELETE` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-destroy.md](api-v1-admin-amenity-categories-destroy.md) |
| `api.v1.admin.auth.login` | `POST` | `/api/v1/admin/auth/login` | [api-v1-admin-auth-login.md](api-v1-admin-auth-login.md) |
| `api.v1.admin.auth.change-password` | `PATCH` | `/api/v1/admin/auth/change-password` | [api-v1-admin-auth-change-password.md](api-v1-admin-auth-change-password.md) |
| `api.v1.admin.auth.logout` | `POST` | `/api/v1/admin/auth/logout` | [api-v1-admin-auth-logout.md](api-v1-admin-auth-logout.md) |
| `api.v1.admin.auth.me` | `GET / HEAD` | `/api/v1/admin/auth/me` | [api-v1-admin-auth-me.md](api-v1-admin-auth-me.md) |
| `api.v1.admin.auth.sessions.index` | `GET / HEAD` | `/api/v1/admin/auth/sessions` | [api-v1-admin-auth-sessions-index.md](api-v1-admin-auth-sessions-index.md) |
| `api.v1.admin.auth.sessions.destroy` | `DELETE` | `/api/v1/admin/auth/sessions/{session}` | [api-v1-admin-auth-sessions-destroy.md](api-v1-admin-auth-sessions-destroy.md) |
| `api.v1.admin.auth.logout-all` | `POST` | `/api/v1/admin/auth/logout-all` | [api-v1-admin-auth-logout-all.md](api-v1-admin-auth-logout-all.md) |
| `api.v1.admin.users.index` | `GET / HEAD` | `/api/v1/admin/users` | [api-v1-admin-users-index.md](api-v1-admin-users-index.md) |
| `api.v1.admin.users.show` | `GET / HEAD` | `/api/v1/admin/users/{user}` | [api-v1-admin-users-show.md](api-v1-admin-users-show.md) |
| `api.v1.admin.users.update` | `PATCH` | `/api/v1/admin/users/{user}` | [api-v1-admin-users-update.md](api-v1-admin-users-update.md) |
| `api.v1.admin.cities.index` | `GET / HEAD` | `/api/v1/admin/cities` | [api-v1-admin-cities-index.md](api-v1-admin-cities-index.md) |
| `api.v1.admin.cities.store` | `POST` | `/api/v1/admin/cities` | [api-v1-admin-cities-store.md](api-v1-admin-cities-store.md) |
| `api.v1.admin.cities.show` | `GET / HEAD` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-show.md](api-v1-admin-cities-show.md) |
| `api.v1.admin.cities.update` | `PUT / PATCH` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-update.md](api-v1-admin-cities-update.md) |
| `api.v1.admin.cities.destroy` | `DELETE` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-destroy.md](api-v1-admin-cities-destroy.md) |
| `api.v1.admin.hotels.index` | `GET / HEAD` | `/api/v1/admin/hotels` | [api-v1-admin-hotels-index.md](api-v1-admin-hotels-index.md) |
| `api.v1.admin.hotels.store` | `POST` | `/api/v1/admin/hotels` | [api-v1-admin-hotels-store.md](api-v1-admin-hotels-store.md) |
| `api.v1.admin.hotels.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}` | [api-v1-admin-hotels-show.md](api-v1-admin-hotels-show.md) |
| `api.v1.admin.hotels.update` | `PUT / PATCH` | `/api/v1/admin/hotels/{hotel}` | [api-v1-admin-hotels-update.md](api-v1-admin-hotels-update.md) |
| `api.v1.admin.hotels.amenities.attach` | `POST` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | [api-v1-admin-hotels-amenities-attach.md](api-v1-admin-hotels-amenities-attach.md) |
| `api.v1.admin.hotels.amenities.detach` | `DELETE` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | [api-v1-admin-hotels-amenities-detach.md](api-v1-admin-hotels-amenities-detach.md) |
| `api.v1.admin.hotels.gallery.categories.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | [api-v1-admin-hotels-gallery-categories-index.md](api-v1-admin-hotels-gallery-categories-index.md) |
| `api.v1.admin.hotels.gallery.categories.store` | `POST` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | [api-v1-admin-hotels-gallery-categories-store.md](api-v1-admin-hotels-gallery-categories-store.md) |
| `api.v1.admin.hotels.gallery.categories.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-show.md](api-v1-admin-hotels-gallery-categories-show.md) |
| `api.v1.admin.hotels.gallery.categories.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-update.md](api-v1-admin-hotels-gallery-categories-update.md) |
| `api.v1.admin.hotels.gallery.categories.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-patch.md](api-v1-admin-hotels-gallery-categories-patch.md) |
| `api.v1.admin.hotels.gallery.categories.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-destroy.md](api-v1-admin-hotels-gallery-categories-destroy.md) |
| `api.v1.admin.hotels.gallery.media.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/media` | [api-v1-admin-hotels-gallery-media-index.md](api-v1-admin-hotels-gallery-media-index.md) |
| `api.v1.admin.hotels.gallery.media.store` | `POST` | `/api/v1/admin/hotels/{hotel}/gallery/media` | [api-v1-admin-hotels-gallery-media-store.md](api-v1-admin-hotels-gallery-media-store.md) |
| `api.v1.admin.hotels.gallery.media.reorder` | `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/media/order` | [api-v1-admin-hotels-gallery-media-reorder.md](api-v1-admin-hotels-gallery-media-reorder.md) |
| `api.v1.admin.hotels.gallery.media.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}` | [api-v1-admin-hotels-gallery-media-destroy.md](api-v1-admin-hotels-gallery-media-destroy.md) |
| `api.v1.admin.hotels.policies.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/policies` | [api-v1-admin-hotels-policies-index.md](api-v1-admin-hotels-policies-index.md) |
| `api.v1.admin.hotels.policies.store` | `POST` | `/api/v1/admin/hotels/{hotel}/policies` | [api-v1-admin-hotels-policies-store.md](api-v1-admin-hotels-policies-store.md) |
| `api.v1.admin.hotels.policies.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-show.md](api-v1-admin-hotels-policies-show.md) |
| `api.v1.admin.hotels.policies.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-update.md](api-v1-admin-hotels-policies-update.md) |
| `api.v1.admin.hotels.policies.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-patch.md](api-v1-admin-hotels-policies-patch.md) |
| `api.v1.admin.hotels.policies.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-destroy.md](api-v1-admin-hotels-policies-destroy.md) |
| `api.v1.admin.hotels.reviews.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/reviews` | [api-v1-admin-hotels-reviews-index.md](api-v1-admin-hotels-reviews-index.md) |
| `api.v1.admin.hotels.reviews.update` | `PATCH` | `/api/v1/admin/hotels/{hotel}/reviews/{review}` | [api-v1-admin-hotels-reviews-update.md](api-v1-admin-hotels-reviews-update.md) |
| `api.v1.admin.hotel-reviews.index` | `GET / HEAD` | `/api/v1/admin/hotel-reviews` | [api-v1-admin-hotel-reviews-index.md](api-v1-admin-hotel-reviews-index.md) |
| `api.v1.admin.hotel-reviews.show` | `GET / HEAD` | `/api/v1/admin/hotel-reviews/{review}` | [api-v1-admin-hotel-reviews-show.md](api-v1-admin-hotel-reviews-show.md) |
| `api.v1.admin.hotel-reviews.update` | `PATCH` | `/api/v1/admin/hotel-reviews/{review}` | [api-v1-admin-hotel-reviews-update.md](api-v1-admin-hotel-reviews-update.md) |
| `api.v1.admin.hotel-reviews.destroy` | `DELETE` | `/api/v1/admin/hotel-reviews/{review}` | [api-v1-admin-hotel-reviews-destroy.md](api-v1-admin-hotel-reviews-destroy.md) |
| `api.v1.rooms.show` | `GET / HEAD` | `/api/v1/rooms/{room}` | [api-v1-rooms-show.md](api-v1-rooms-show.md) |
| `api.v1.admin.meal-plan-types.index` | `GET / HEAD` | `/api/v1/admin/meal-plan-types` | [api-v1-admin-meal-plan-types-index.md](api-v1-admin-meal-plan-types-index.md) |
| `api.v1.admin.hotels.rooms.featured-image.store` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image` | [api-v1-admin-hotels-rooms-featured-image-store.md](api-v1-admin-hotels-rooms-featured-image-store.md) |
| `api.v1.admin.hotels.rooms.featured-image.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image` | [api-v1-admin-hotels-rooms-featured-image-destroy.md](api-v1-admin-hotels-rooms-featured-image-destroy.md) |
| `api.v1.admin.hotels.rooms.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms` | [api-v1-admin-hotels-rooms-index.md](api-v1-admin-hotels-rooms-index.md) |
| `api.v1.admin.hotels.rooms.store` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms` | [api-v1-admin-hotels-rooms-store.md](api-v1-admin-hotels-rooms-store.md) |
| `api.v1.admin.hotels.rooms.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-show.md](api-v1-admin-hotels-rooms-show.md) |
| `api.v1.admin.hotels.rooms.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-update.md](api-v1-admin-hotels-rooms-update.md) |
| `api.v1.admin.hotels.rooms.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-patch.md](api-v1-admin-hotels-rooms-patch.md) |
| `api.v1.admin.hotels.rooms.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-destroy.md](api-v1-admin-hotels-rooms-destroy.md) |
| `api.v1.admin.hotels.rooms.meal-plans.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | [api-v1-admin-hotels-rooms-meal-plans-index.md](api-v1-admin-hotels-rooms-meal-plans-index.md) |
| `api.v1.admin.hotels.rooms.meal-plans.store` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | [api-v1-admin-hotels-rooms-meal-plans-store.md](api-v1-admin-hotels-rooms-meal-plans-store.md) |
| `api.v1.admin.hotels.rooms.meal-plans.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-show.md](api-v1-admin-hotels-rooms-meal-plans-show.md) |
| `api.v1.admin.hotels.rooms.meal-plans.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-update.md](api-v1-admin-hotels-rooms-meal-plans-update.md) |
| `api.v1.admin.hotels.rooms.meal-plans.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-patch.md](api-v1-admin-hotels-rooms-meal-plans-patch.md) |
| `api.v1.admin.hotels.rooms.meal-plans.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-destroy.md](api-v1-admin-hotels-rooms-meal-plans-destroy.md) |
| `api.v1.admin.streets.index` | `GET / HEAD` | `/api/v1/admin/streets` | [api-v1-admin-streets-index.md](api-v1-admin-streets-index.md) |
| `api.v1.admin.streets.store` | `POST` | `/api/v1/admin/streets` | [api-v1-admin-streets-store.md](api-v1-admin-streets-store.md) |
| `api.v1.admin.streets.show` | `GET / HEAD` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-show.md](api-v1-admin-streets-show.md) |
| `api.v1.admin.streets.update` | `PUT / PATCH` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-update.md](api-v1-admin-streets-update.md) |
| `api.v1.admin.streets.destroy` | `DELETE` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-destroy.md](api-v1-admin-streets-destroy.md) |
| `api.v1.amenities.index` | `GET / HEAD` | `/api/v1/amenities` | [api-v1-amenities-index.md](api-v1-amenities-index.md) |
| `api.v1.amenity-categories.index` | `GET / HEAD` | `/api/v1/amenity-categories` | [api-v1-amenity-categories-index.md](api-v1-amenity-categories-index.md) |
| `api.v1.cities.index` | `GET / HEAD` | `/api/v1/cities` | [api-v1-cities-index.md](api-v1-cities-index.md) |
| `api.v1.cities.streets` | `GET / HEAD` | `/api/v1/cities/{city:slug}/streets` | [api-v1-cities-streets.md](api-v1-cities-streets.md) |
| `api.v1.health` | `GET / HEAD` | `/api/v1/health` | [api-v1-health.md](api-v1-health.md) |
| `api.v1.hotels.index` | `GET / HEAD` | `/api/v1/hotels` | [api-v1-hotels-index.md](api-v1-hotels-index.md) |
| `api.v1.hotels.show` | `GET / HEAD` | `/api/v1/hotels/{hotel:slug}` | [api-v1-hotels-show.md](api-v1-hotels-show.md) |
| `api.v1.hotels.reviews.index` | `GET / HEAD` | `/api/v1/hotels/{hotel:slug}/reviews` | [api-v1-hotels-reviews-index.md](api-v1-hotels-reviews-index.md) |
| `api.v1.hotels.reviews.store` | `POST` | `/api/v1/hotels/{hotel:slug}/reviews` | [api-v1-hotels-reviews-store.md](api-v1-hotels-reviews-store.md) |
| `api.v1.cities.show` | `GET / HEAD` | `/api/v1/cities/{city:slug}` | [api-v1-cities-show.md](api-v1-cities-show.md) |
| `api.v1.provinces.index` | `GET / HEAD` | `/api/v1/provinces` | [api-v1-provinces-index.md](api-v1-provinces-index.md) |
| `api.v1.provinces.cities.index` | `GET / HEAD` | `/api/v1/provinces/{province:slug}/cities` | [api-v1-provinces-cities-index.md](api-v1-provinces-cities-index.md) |
| `api.v1.hotel-types.index` | `GET / HEAD` | `/api/v1/hotel-types` | [api-v1-hotel-types-index.md](api-v1-hotel-types-index.md) |
| `api.v1.admin.provinces.index` | `GET / HEAD` | `/api/v1/admin/provinces` | [api-v1-admin-provinces-index.md](api-v1-admin-provinces-index.md) |
| `api.v1.admin.provinces.store` | `POST` | `/api/v1/admin/provinces` | [api-v1-admin-provinces-store.md](api-v1-admin-provinces-store.md) |
| `api.v1.admin.provinces.show` | `GET / HEAD` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-show.md](api-v1-admin-provinces-show.md) |
| `api.v1.admin.provinces.update` | `PUT / PATCH` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-update.md](api-v1-admin-provinces-update.md) |
| `api.v1.admin.provinces.destroy` | `DELETE` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-destroy.md](api-v1-admin-provinces-destroy.md) |
| `api.v1.admin.hotel-types.index` | `GET / HEAD` | `/api/v1/admin/hotel-types` | [api-v1-admin-hotel-types-index.md](api-v1-admin-hotel-types-index.md) |
| `api.v1.admin.hotel-types.store` | `POST` | `/api/v1/admin/hotel-types` | [api-v1-admin-hotel-types-store.md](api-v1-admin-hotel-types-store.md) |
| `api.v1.admin.hotel-types.show` | `GET / HEAD` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-show.md](api-v1-admin-hotel-types-show.md) |
| `api.v1.admin.hotel-types.update` | `PUT / PATCH` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-update.md](api-v1-admin-hotel-types-update.md) |
| `api.v1.admin.hotel-types.destroy` | `DELETE` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-destroy.md](api-v1-admin-hotel-types-destroy.md) |
| `api.v1.admin.provinces.featured-image.store` | `POST` | `/api/v1/admin/provinces/{province}/featured-image` | [api-v1-admin-provinces-featured-image-store.md](api-v1-admin-provinces-featured-image-store.md) |
| `api.v1.admin.provinces.featured-image.destroy` | `DELETE` | `/api/v1/admin/provinces/{province}/featured-image` | [api-v1-admin-provinces-featured-image-destroy.md](api-v1-admin-provinces-featured-image-destroy.md) |
| `api.v1.admin.cities.featured-image.store` | `POST` | `/api/v1/admin/cities/{city}/featured-image` | [api-v1-admin-cities-featured-image-store.md](api-v1-admin-cities-featured-image-store.md) |
| `api.v1.admin.cities.featured-image.destroy` | `DELETE` | `/api/v1/admin/cities/{city}/featured-image` | [api-v1-admin-cities-featured-image-destroy.md](api-v1-admin-cities-featured-image-destroy.md) |
| `api.v1.admin.hotels.featured-image.store` | `POST` | `/api/v1/admin/hotels/{hotel}/featured-image` | [api-v1-admin-hotels-featured-image-store.md](api-v1-admin-hotels-featured-image-store.md) |
| `api.v1.admin.hotels.featured-image.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/featured-image` | [api-v1-admin-hotels-featured-image-destroy.md](api-v1-admin-hotels-featured-image-destroy.md) |
| `api.v1.admin.hotels.intro-video.store` | `POST` | `/api/v1/admin/hotels/{hotel}/intro-video` | [api-v1-admin-hotels-intro-video-store.md](api-v1-admin-hotels-intro-video-store.md) |
| `api.v1.admin.hotels.intro-video.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/intro-video` | [api-v1-admin-hotels-intro-video-destroy.md](api-v1-admin-hotels-intro-video-destroy.md) |
| `api.v1.admin.hotels.intro-video-poster.store` | `POST` | `/api/v1/admin/hotels/{hotel}/intro-video-poster` | [api-v1-admin-hotels-intro-video-poster-store.md](api-v1-admin-hotels-intro-video-poster-store.md) |
| `api.v1.admin.hotels.intro-video-poster.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/intro-video-poster` | [api-v1-admin-hotels-intro-video-poster-destroy.md](api-v1-admin-hotels-intro-video-poster-destroy.md) |


## Routeهای Phase 08 — قیمت‌گذاری و تقویم

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.meal-plans.calendar` | `GET / HEAD` | `/api/v1/meal-plans/{mealPlan}/calendar` | [api-v1-meal-plans-calendar.md](api-v1-meal-plans-calendar.md) |
| `api.v1.meal-plans.quote` | `GET / HEAD` | `/api/v1/meal-plans/{mealPlan}/quote` | [api-v1-meal-plans-quote.md](api-v1-meal-plans-quote.md) |
| `api.v1.admin.hotels.rooms.meal-plans.daily-prices.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices` | [api-v1-admin-hotels-rooms-meal-plans-daily-prices-index.md](api-v1-admin-hotels-rooms-meal-plans-daily-prices-index.md) |
| `api.v1.admin.hotels.rooms.meal-plans.daily-prices.bulk-update` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk` | [api-v1-admin-hotels-rooms-meal-plans-daily-prices-bulk-update.md](api-v1-admin-hotels-rooms-meal-plans-daily-prices-bulk-update.md) |
| `api.v1.admin.hotels.rooms.meal-plans.daily-prices.bulk-destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk` | [api-v1-admin-hotels-rooms-meal-plans-daily-prices-bulk-destroy.md](api-v1-admin-hotels-rooms-meal-plans-daily-prices-bulk-destroy.md) |
| `api.v1.admin.hotels.rooms.meal-plans.daily-prices.update` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}` | [api-v1-admin-hotels-rooms-meal-plans-daily-prices-update.md](api-v1-admin-hotels-rooms-meal-plans-daily-prices-update.md) |
| `api.v1.admin.hotels.rooms.meal-plans.daily-prices.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}` | [api-v1-admin-hotels-rooms-meal-plans-daily-prices-destroy.md](api-v1-admin-hotels-rooms-meal-plans-daily-prices-destroy.md) |
| `api.v1.admin.hotels.child-age-ranges.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/child-age-ranges` | [api-v1-admin-hotels-child-age-ranges-index.md](api-v1-admin-hotels-child-age-ranges-index.md) |
| `api.v1.admin.hotels.child-age-ranges.store` | `POST` | `/api/v1/admin/hotels/{hotel}/child-age-ranges` | [api-v1-admin-hotels-child-age-ranges-store.md](api-v1-admin-hotels-child-age-ranges-store.md) |
| `api.v1.admin.hotels.child-age-ranges.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/child-age-ranges/{ageRange}` | [api-v1-admin-hotels-child-age-ranges-show.md](api-v1-admin-hotels-child-age-ranges-show.md) |
| `api.v1.admin.hotels.child-age-ranges.update` | `PUT / PATCH` | `/api/v1/admin/hotels/{hotel}/child-age-ranges/{ageRange}` | [api-v1-admin-hotels-child-age-ranges-update.md](api-v1-admin-hotels-child-age-ranges-update.md) |
| `api.v1.admin.hotels.child-age-ranges.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/child-age-ranges/{ageRange}` | [api-v1-admin-hotels-child-age-ranges-destroy.md](api-v1-admin-hotels-child-age-ranges-destroy.md) |

| `api.v1.faqs.site` | `GET / HEAD` | `/api/v1/faqs` | [api-v1-faqs-site.md](api-v1-faqs-site.md) |
| `api.v1.provinces.show` | `GET / HEAD` | `/api/v1/provinces/{province}` | [api-v1-provinces-show.md](api-v1-provinces-show.md) |
| `api.v1.admin.faq-bank.items.index` | `GET / HEAD` | `/api/v1/admin/faq-bank/{scope}/items` | [api-v1-admin-faq-bank-items-index.md](api-v1-admin-faq-bank-items-index.md) |
| `api.v1.admin.faq-bank.items.store` | `POST` | `/api/v1/admin/faq-bank/{scope}/items` | [api-v1-admin-faq-bank-items-store.md](api-v1-admin-faq-bank-items-store.md) |
| `api.v1.admin.faq-bank.items.show` | `GET / HEAD` | `/api/v1/admin/faq-bank/{scope}/items/{item}` | [api-v1-admin-faq-bank-items-show.md](api-v1-admin-faq-bank-items-show.md) |
| `api.v1.admin.faq-bank.items.update` | `PATCH` | `/api/v1/admin/faq-bank/{scope}/items/{item}` | [api-v1-admin-faq-bank-items-update.md](api-v1-admin-faq-bank-items-update.md) |
| `api.v1.admin.faq-bank.items.destroy` | `DELETE` | `/api/v1/admin/faq-bank/{scope}/items/{item}` | [api-v1-admin-faq-bank-items-destroy.md](api-v1-admin-faq-bank-items-destroy.md) |
| `api.v1.admin.faqs.owner.show` | `GET / HEAD` | `/api/v1/admin/faqs/{scope}/{owner}` | [api-v1-admin-faqs-owner-show.md](api-v1-admin-faqs-owner-show.md) |
| `api.v1.admin.faqs.owner.bank-items.replace` | `PUT` | `/api/v1/admin/faqs/{scope}/{owner}/bank-items` | [api-v1-admin-faqs-owner-bank-items-replace.md](api-v1-admin-faqs-owner-bank-items-replace.md) |
| `api.v1.admin.faqs.owner.custom.store` | `POST` | `/api/v1/admin/faqs/{scope}/{owner}/custom` | [api-v1-admin-faqs-owner-custom-store.md](api-v1-admin-faqs-owner-custom-store.md) |
| `api.v1.admin.faqs.owner.custom.update` | `PATCH` | `/api/v1/admin/faqs/{scope}/{owner}/custom/{faq}` | [api-v1-admin-faqs-owner-custom-update.md](api-v1-admin-faqs-owner-custom-update.md) |
| `api.v1.admin.faqs.owner.custom.destroy` | `DELETE` | `/api/v1/admin/faqs/{scope}/{owner}/custom/{faq}` | [api-v1-admin-faqs-owner-custom-destroy.md](api-v1-admin-faqs-owner-custom-destroy.md) |
| `api.v1.admin.faqs.site.show` | `GET / HEAD` | `/api/v1/admin/faqs/site` | [api-v1-admin-faqs-site-show.md](api-v1-admin-faqs-site-show.md) |
| `api.v1.admin.faqs.site.bank-items.replace` | `PUT` | `/api/v1/admin/faqs/site/bank-items` | [api-v1-admin-faqs-site-bank-items-replace.md](api-v1-admin-faqs-site-bank-items-replace.md) |
| `api.v1.admin.faqs.site.custom.store` | `POST` | `/api/v1/admin/faqs/site/custom` | [api-v1-admin-faqs-site-custom-store.md](api-v1-admin-faqs-site-custom-store.md) |
| `api.v1.admin.faqs.site.custom.update` | `PATCH` | `/api/v1/admin/faqs/site/custom/{faq}` | [api-v1-admin-faqs-site-custom-update.md](api-v1-admin-faqs-site-custom-update.md) |
| `api.v1.admin.faqs.site.custom.destroy` | `DELETE` | `/api/v1/admin/faqs/site/custom/{faq}` | [api-v1-admin-faqs-site-custom-destroy.md](api-v1-admin-faqs-site-custom-destroy.md) |


## Routeهای Phase 11 — Landing Pages

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.landing-categories.index` | `GET / HEAD` | `/api/v1/landing-categories` | [api-v1-landing-categories-index.md](api-v1-landing-categories-index.md) |
| `api.v1.landings.index` | `GET / HEAD` | `/api/v1/landings` | [api-v1-landings-index.md](api-v1-landings-index.md) |
| `api.v1.landings.show` | `GET / HEAD` | `/api/v1/landings/{slug}` | [api-v1-landings-show.md](api-v1-landings-show.md) |
| `api.v1.admin.landing-categories.index` | `GET / HEAD` | `/api/v1/admin/landing-categories` | [api-v1-admin-landing-categories-index.md](api-v1-admin-landing-categories-index.md) |
| `api.v1.admin.landing-categories.store` | `POST` | `/api/v1/admin/landing-categories` | [api-v1-admin-landing-categories-store.md](api-v1-admin-landing-categories-store.md) |
| `api.v1.admin.landing-categories.show` | `GET / HEAD` | `/api/v1/admin/landing-categories/{landing_category}` | [api-v1-admin-landing-categories-show.md](api-v1-admin-landing-categories-show.md) |
| `api.v1.admin.landing-categories.update` | `PUT / PATCH` | `/api/v1/admin/landing-categories/{landing_category}` | [api-v1-admin-landing-categories-update.md](api-v1-admin-landing-categories-update.md) |
| `api.v1.admin.landing-categories.destroy` | `DELETE` | `/api/v1/admin/landing-categories/{landing_category}` | [api-v1-admin-landing-categories-destroy.md](api-v1-admin-landing-categories-destroy.md) |
| `api.v1.admin.landings.index` | `GET / HEAD` | `/api/v1/admin/landings` | [api-v1-admin-landings-index.md](api-v1-admin-landings-index.md) |
| `api.v1.admin.landings.store` | `POST` | `/api/v1/admin/landings` | [api-v1-admin-landings-store.md](api-v1-admin-landings-store.md) |
| `api.v1.admin.landings.show` | `GET / HEAD` | `/api/v1/admin/landings/{landing}` | [api-v1-admin-landings-show.md](api-v1-admin-landings-show.md) |
| `api.v1.admin.landings.update` | `PUT / PATCH` | `/api/v1/admin/landings/{landing}` | [api-v1-admin-landings-update.md](api-v1-admin-landings-update.md) |
| `api.v1.admin.landings.destroy` | `DELETE` | `/api/v1/admin/landings/{landing}` | [api-v1-admin-landings-destroy.md](api-v1-admin-landings-destroy.md) |
| `api.v1.admin.landings.hotels.replace` | `PUT` | `/api/v1/admin/landings/{landing}/hotels` | [api-v1-admin-landings-hotels-replace.md](api-v1-admin-landings-hotels-replace.md) |
| `api.v1.admin.landings.featured-image.store` | `POST` | `/api/v1/admin/landings/{landing}/featured-image` | [api-v1-admin-landings-featured-image-store.md](api-v1-admin-landings-featured-image-store.md) |
| `api.v1.admin.landings.featured-image.destroy` | `DELETE` | `/api/v1/admin/landings/{landing}/featured-image` | [api-v1-admin-landings-featured-image-destroy.md](api-v1-admin-landings-featured-image-destroy.md) |

## Article و Article Reviews — Phase 12

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.article-categories.index` | `GET / HEAD` | `/api/v1/article-categories` | [api-v1-api-v1-article-categories-index.md](api-v1-api-v1-article-categories-index.md) |
| `api.v1.articles.index` | `GET / HEAD` | `/api/v1/articles` | [api-v1-api-v1-articles-index.md](api-v1-api-v1-articles-index.md) |
| `api.v1.articles.show` | `GET / HEAD` | `/api/v1/articles/{article}` | [api-v1-api-v1-articles-show.md](api-v1-api-v1-articles-show.md) |
| `api.v1.articles.reviews.index` | `GET / HEAD` | `/api/v1/articles/{article}/reviews` | [api-v1-api-v1-articles-reviews-index.md](api-v1-api-v1-articles-reviews-index.md) |
| `api.v1.articles.reviews.store` | `POST` | `/api/v1/articles/{article}/reviews` | [api-v1-api-v1-articles-reviews-store.md](api-v1-api-v1-articles-reviews-store.md) |
| `api.v1.admin.article-categories.index` | `GET / HEAD` | `/api/v1/admin/article-categories` | [api-v1-api-v1-admin-article-categories-index.md](api-v1-api-v1-admin-article-categories-index.md) |
| `api.v1.admin.article-categories.store` | `POST` | `/api/v1/admin/article-categories` | [api-v1-api-v1-admin-article-categories-store.md](api-v1-api-v1-admin-article-categories-store.md) |
| `api.v1.admin.article-categories.show` | `GET / HEAD` | `/api/v1/admin/article-categories/{article_category}` | [api-v1-api-v1-admin-article-categories-show.md](api-v1-api-v1-admin-article-categories-show.md) |
| `api.v1.admin.article-categories.update` | `PUT / PATCH` | `/api/v1/admin/article-categories/{article_category}` | [api-v1-api-v1-admin-article-categories-update.md](api-v1-api-v1-admin-article-categories-update.md) |
| `api.v1.admin.article-categories.destroy` | `DELETE` | `/api/v1/admin/article-categories/{article_category}` | [api-v1-api-v1-admin-article-categories-destroy.md](api-v1-api-v1-admin-article-categories-destroy.md) |
| `api.v1.admin.articles.index` | `GET / HEAD` | `/api/v1/admin/articles` | [api-v1-api-v1-admin-articles-index.md](api-v1-api-v1-admin-articles-index.md) |
| `api.v1.admin.articles.store` | `POST` | `/api/v1/admin/articles` | [api-v1-api-v1-admin-articles-store.md](api-v1-api-v1-admin-articles-store.md) |
| `api.v1.admin.articles.show` | `GET / HEAD` | `/api/v1/admin/articles/{article}` | [api-v1-api-v1-admin-articles-show.md](api-v1-api-v1-admin-articles-show.md) |
| `api.v1.admin.articles.update` | `PUT / PATCH` | `/api/v1/admin/articles/{article}` | [api-v1-api-v1-admin-articles-update.md](api-v1-api-v1-admin-articles-update.md) |
| `api.v1.admin.articles.destroy` | `DELETE` | `/api/v1/admin/articles/{article}` | [api-v1-api-v1-admin-articles-destroy.md](api-v1-api-v1-admin-articles-destroy.md) |
| `api.v1.admin.articles.hotels.replace` | `PUT` | `/api/v1/admin/articles/{article}/hotels` | [api-v1-api-v1-admin-articles-hotels-replace.md](api-v1-api-v1-admin-articles-hotels-replace.md) |
| `api.v1.admin.articles.landings.replace` | `PUT` | `/api/v1/admin/articles/{article}/landings` | [api-v1-api-v1-admin-articles-landings-replace.md](api-v1-api-v1-admin-articles-landings-replace.md) |
| `api.v1.admin.articles.featured-image.store` | `POST` | `/api/v1/admin/articles/{article}/featured-image` | [api-v1-api-v1-admin-articles-featured-image-store.md](api-v1-api-v1-admin-articles-featured-image-store.md) |
| `api.v1.admin.articles.featured-image.destroy` | `DELETE` | `/api/v1/admin/articles/{article}/featured-image` | [api-v1-api-v1-admin-articles-featured-image-destroy.md](api-v1-api-v1-admin-articles-featured-image-destroy.md) |
| `api.v1.admin.articles.content-media.store` | `POST` | `/api/v1/admin/articles/{article}/content-media` | [api-v1-api-v1-admin-articles-content-media-store.md](api-v1-api-v1-admin-articles-content-media-store.md) |
| `api.v1.admin.articles.content-media.destroy` | `DELETE` | `/api/v1/admin/articles/{article}/content-media/{media}` | [api-v1-api-v1-admin-articles-content-media-destroy.md](api-v1-api-v1-admin-articles-content-media-destroy.md) |
| `api.v1.admin.article-reviews.index` | `GET / HEAD` | `/api/v1/admin/article-reviews` | [api-v1-api-v1-admin-article-reviews-index.md](api-v1-api-v1-admin-article-reviews-index.md) |
| `api.v1.admin.article-reviews.show` | `GET / HEAD` | `/api/v1/admin/article-reviews/{review}` | [api-v1-api-v1-admin-article-reviews-show.md](api-v1-api-v1-admin-article-reviews-show.md) |
| `api.v1.admin.article-reviews.update` | `PATCH` | `/api/v1/admin/article-reviews/{review}` | [api-v1-api-v1-admin-article-reviews-update.md](api-v1-api-v1-admin-article-reviews-update.md) |
| `api.v1.admin.article-reviews.destroy` | `DELETE` | `/api/v1/admin/article-reviews/{review}` | [api-v1-api-v1-admin-article-reviews-destroy.md](api-v1-api-v1-admin-article-reviews-destroy.md) |
| `api.v1.admin.articles.reviews.index` | `GET / HEAD` | `/api/v1/admin/articles/{article}/reviews` | [api-v1-api-v1-admin-articles-reviews-index.md](api-v1-api-v1-admin-articles-reviews-index.md) |
| `api.v1.admin.articles.reviews.update` | `PATCH` | `/api/v1/admin/articles/{article}/reviews/{review}` | [api-v1-api-v1-admin-articles-reviews-update.md](api-v1-api-v1-admin-articles-reviews-update.md) |


## جاذبه‌های گردشگری — Phase 13

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.attraction-categories.index` | `GET / HEAD` | `/api/v1/attraction-categories` | [api-v1-attraction-categories-index.md](api-v1-attraction-categories-index.md) |
| `api.v1.attractions.index` | `GET / HEAD` | `/api/v1/attractions` | [api-v1-attractions-index.md](api-v1-attractions-index.md) |
| `api.v1.attractions.show` | `GET / HEAD` | `/api/v1/attractions/{attraction:slug}` | [api-v1-attractions-show.md](api-v1-attractions-show.md) |
| `api.v1.admin.attraction-categories.index` | `GET / HEAD` | `/api/v1/admin/attraction-categories` | [api-v1-admin-attraction-categories-index.md](api-v1-admin-attraction-categories-index.md) |
| `api.v1.admin.attraction-categories.store` | `POST` | `/api/v1/admin/attraction-categories` | [api-v1-admin-attraction-categories-store.md](api-v1-admin-attraction-categories-store.md) |
| `api.v1.admin.attraction-categories.show` | `GET / HEAD` | `/api/v1/admin/attraction-categories/{attraction_category}` | [api-v1-admin-attraction-categories-show.md](api-v1-admin-attraction-categories-show.md) |
| `api.v1.admin.attraction-categories.update` | `PUT / PATCH` | `/api/v1/admin/attraction-categories/{attraction_category}` | [api-v1-admin-attraction-categories-update.md](api-v1-admin-attraction-categories-update.md) |
| `api.v1.admin.attraction-categories.destroy` | `DELETE` | `/api/v1/admin/attraction-categories/{attraction_category}` | [api-v1-admin-attraction-categories-destroy.md](api-v1-admin-attraction-categories-destroy.md) |
| `api.v1.admin.attractions.index` | `GET / HEAD` | `/api/v1/admin/attractions` | [api-v1-admin-attractions-index.md](api-v1-admin-attractions-index.md) |
| `api.v1.admin.attractions.store` | `POST` | `/api/v1/admin/attractions` | [api-v1-admin-attractions-store.md](api-v1-admin-attractions-store.md) |
| `api.v1.admin.attractions.show` | `GET / HEAD` | `/api/v1/admin/attractions/{attraction}` | [api-v1-admin-attractions-show.md](api-v1-admin-attractions-show.md) |
| `api.v1.admin.attractions.update` | `PUT / PATCH` | `/api/v1/admin/attractions/{attraction}` | [api-v1-admin-attractions-update.md](api-v1-admin-attractions-update.md) |
| `api.v1.admin.attractions.destroy` | `DELETE` | `/api/v1/admin/attractions/{attraction}` | [api-v1-admin-attractions-destroy.md](api-v1-admin-attractions-destroy.md) |
| `api.v1.admin.attractions.featured-image.store` | `POST` | `/api/v1/admin/attractions/{attraction}/featured-image` | [api-v1-admin-attractions-featured-image-store.md](api-v1-admin-attractions-featured-image-store.md) |
| `api.v1.admin.attractions.featured-image.destroy` | `DELETE` | `/api/v1/admin/attractions/{attraction}/featured-image` | [api-v1-admin-attractions-featured-image-destroy.md](api-v1-admin-attractions-featured-image-destroy.md) |
| `api.v1.admin.attractions.gallery.store` | `POST` | `/api/v1/admin/attractions/{attraction}/gallery` | [api-v1-admin-attractions-gallery-store.md](api-v1-admin-attractions-gallery-store.md) |
| `api.v1.admin.attractions.gallery.reorder` | `PUT` | `/api/v1/admin/attractions/{attraction}/gallery/order` | [api-v1-admin-attractions-gallery-reorder.md](api-v1-admin-attractions-gallery-reorder.md) |
| `api.v1.admin.attractions.gallery.destroy` | `DELETE` | `/api/v1/admin/attractions/{attraction}/gallery/{media}` | [api-v1-admin-attractions-gallery-destroy.md](api-v1-admin-attractions-gallery-destroy.md) |
| `api.v1.admin.hotels.attractions.replace` | `PUT` | `/api/v1/admin/hotels/{hotel}/attractions` | [api-v1-admin-hotels-attractions-replace.md](api-v1-admin-hotels-attractions-replace.md) |

## Phase 15 — بنر و استوری

- [api-v1-admin-banners-destroy.md](api-v1-admin-banners-destroy.md)
- [api-v1-admin-banners-image-destroy.md](api-v1-admin-banners-image-destroy.md)
- [api-v1-admin-banners-image-store.md](api-v1-admin-banners-image-store.md)
- [api-v1-admin-banners-index.md](api-v1-admin-banners-index.md)
- [api-v1-admin-banners-show.md](api-v1-admin-banners-show.md)
- [api-v1-admin-banners-store.md](api-v1-admin-banners-store.md)
- [api-v1-admin-banners-update.md](api-v1-admin-banners-update.md)
- [api-v1-admin-story-groups-cover-destroy.md](api-v1-admin-story-groups-cover-destroy.md)
- [api-v1-admin-story-groups-cover-store.md](api-v1-admin-story-groups-cover-store.md)
- [api-v1-admin-story-groups-destroy.md](api-v1-admin-story-groups-destroy.md)
- [api-v1-admin-story-groups-index.md](api-v1-admin-story-groups-index.md)
- [api-v1-admin-story-groups-items-destroy.md](api-v1-admin-story-groups-items-destroy.md)
- [api-v1-admin-story-groups-items-index.md](api-v1-admin-story-groups-items-index.md)
- [api-v1-admin-story-groups-items-media-destroy.md](api-v1-admin-story-groups-items-media-destroy.md)
- [api-v1-admin-story-groups-items-media-store.md](api-v1-admin-story-groups-items-media-store.md)
- [api-v1-admin-story-groups-items-show.md](api-v1-admin-story-groups-items-show.md)
- [api-v1-admin-story-groups-items-store.md](api-v1-admin-story-groups-items-store.md)
- [api-v1-admin-story-groups-items-update.md](api-v1-admin-story-groups-items-update.md)
- [api-v1-admin-story-groups-show.md](api-v1-admin-story-groups-show.md)
- [api-v1-admin-story-groups-store.md](api-v1-admin-story-groups-store.md)
- [api-v1-admin-story-groups-update.md](api-v1-admin-story-groups-update.md)
- [api-v1-banners-index.md](api-v1-banners-index.md)
- [api-v1-stories-index.md](api-v1-stories-index.md)

- [GET /api/v1/homepage](api-v1-homepage-show.md)

- [GET /api/v1/autocomplete](api-v1-autocomplete-index.md)

- [GET /sitemap.xml](api-sitemap-xml.md)
- [GET /robots.txt](api-robots-txt.md)
