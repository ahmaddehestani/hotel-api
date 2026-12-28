<?php

use App\Http\Controllers\Api\V1\Admin\SeoMetadataController;
use App\Http\Controllers\Api\V1\RedirectResolveController;
use App\Http\Controllers\Api\V1\PublicSeoController;
use App\Http\Controllers\Api\V1\BannerController;
use App\Http\Controllers\Api\V1\StoryController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AmenityCategoryController;
use App\Http\Controllers\Api\V1\AmenityController;
use App\Http\Controllers\Api\V1\CityController;
use App\Http\Controllers\Api\V1\HotelController;
use App\Http\Controllers\Api\V1\HotelReviewController;
use App\Http\Controllers\Api\V1\PricingController;
use App\Http\Controllers\Api\V1\Admin\DailyPriceController;
use App\Http\Controllers\Api\V1\Admin\ChildAgeRangeController;
use App\Http\Controllers\Api\V1\ProvinceController;
use App\Http\Controllers\Api\V1\HotelTypeController;
use App\Http\Controllers\Api\V1\FaqController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\Admin\AmenityCategoryController as AdminAmenityCategoryController;
use App\Http\Controllers\Api\V1\Admin\AmenityController as AdminAmenityController;
use App\Http\Controllers\Api\V1\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\Admin\CityController as AdminCityController;
use App\Http\Controllers\Api\V1\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Api\V1\Admin\StreetController as AdminStreetController;
use App\Http\Controllers\Api\V1\Admin\HotelAmenityController;
use App\Http\Controllers\Api\V1\Admin\HotelGalleryController;
use App\Http\Controllers\Api\V1\Admin\HotelPolicyController;
use App\Http\Controllers\Api\V1\Admin\HotelReviewController as AdminHotelReviewController;
use App\Http\Controllers\Api\V1\Admin\HotelRoomController;
use App\Http\Controllers\Api\V1\Admin\RoomMealPlanController;
use App\Http\Controllers\Api\V1\Admin\ProvinceController as AdminProvinceController;
use App\Http\Controllers\Api\V1\Admin\HotelTypeController as AdminHotelTypeController;
use App\Http\Controllers\Api\V1\Admin\PresentationMediaController;
use App\Http\Controllers\Api\V1\Admin\MealPlanTypeController;
use App\Http\Controllers\Api\V1\Admin\FaqBankItemController;
use App\Http\Controllers\Api\V1\Admin\FaqOwnerController;
use App\Http\Controllers\Api\V1\LandingCategoryController;
use App\Http\Controllers\Api\V1\LandingController;
use App\Http\Controllers\Api\V1\ArticleCategoryController;
use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\ArticleReviewController;
use App\Http\Controllers\Api\V1\AttractionCategoryController;
use App\Http\Controllers\Api\V1\AttractionController;
use App\Http\Controllers\Api\V1\Admin\AttractionCategoryController as AdminAttractionCategoryController;
use App\Http\Controllers\Api\V1\Admin\AttractionController as AdminAttractionController;
use App\Http\Controllers\Api\V1\Admin\HotelAttractionController;
use App\Http\Controllers\Api\V1\Admin\LandingCategoryController as AdminLandingCategoryController;
use App\Http\Controllers\Api\V1\Admin\LandingController as AdminLandingController;
use App\Http\Controllers\Api\V1\Admin\ArticleCategoryController as AdminArticleCategoryController;
use App\Http\Controllers\Api\V1\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Api\V1\Admin\ArticleReviewController as AdminArticleReviewController;

Route::get('/seo/static-pages/{key}', [PublicSeoController::class, 'staticPage'])->name('api.v1.seo.static-pages.show');
Route::get('/seo/resolve', [RedirectResolveController::class, 'show'])->name('api.v1.seo.resolve');

Route::get('/autocomplete', [\App\Http\Controllers\Api\V1\AutocompleteController::class, 'index'])->middleware('throttle:60,1')->name('api.v1.autocomplete.index');
Route::get('/homepage', [\App\Http\Controllers\Api\V1\HomepageController::class, 'show'])->name('api.v1.homepage.show');
Route::get('/site-settings', [\App\Http\Controllers\Api\V1\SiteSettingsController::class, 'show'])->name('api.v1.site-settings.show');
Route::post('/contact-messages', [\App\Http\Controllers\Api\V1\ContactMessageController::class, 'store'])->middleware('throttle:5,1')->name('api.v1.contact-messages.store');
Route::post('/articles/{article:slug}/views', [\App\Http\Controllers\Api\V1\ArticleViewController::class, 'store'])->middleware('throttle:60,1')->name('api.v1.articles.views.store');

Route::get('/banners', [BannerController::class, 'index'])->name('api.v1.banners.index');
Route::get('/stories', [StoryController::class, 'index'])->name('api.v1.stories.index');

Route::get('/health', static function (): JsonResponse {
    return response()->json([
        'data' => [
            'status' => 'ok',
        ],
        'message' => 'رابط برنامه‌نویسی در دسترس است.',
    ]);
})->name('api.v1.health');

Route::get('/cities', [CityController::class, 'index'])->name('api.v1.cities.index');
Route::get('/cities/{city:slug}', [CityController::class, 'show'])->name('api.v1.cities.show');
Route::get('/cities/{city:slug}/streets', [CityController::class, 'streets'])->name('api.v1.cities.streets');
Route::get('/provinces', [ProvinceController::class, 'index'])->name('api.v1.provinces.index');
Route::get('/provinces/{province:slug}', [ProvinceController::class, 'show'])->name('api.v1.provinces.show');
Route::get('/provinces/{province:slug}/cities', [ProvinceController::class, 'cities'])->name('api.v1.provinces.cities.index');
Route::get('/faqs', [FaqController::class, 'site'])->name('api.v1.faqs.site');
Route::get('/landing-categories', [LandingCategoryController::class, 'index'])->name('api.v1.landing-categories.index');
Route::get('/landings', [LandingController::class, 'index'])->name('api.v1.landings.index');
Route::get('/landings/{landing:slug}', [LandingController::class, 'show'])->name('api.v1.landings.show');
Route::get('/article-categories', [ArticleCategoryController::class, 'index'])->name('api.v1.article-categories.index');
Route::get('/articles', [ArticleController::class, 'index'])->name('api.v1.articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('api.v1.articles.show');
Route::get('/attraction-categories', [AttractionCategoryController::class, 'index'])->name('api.v1.attraction-categories.index');
Route::get('/attractions', [AttractionController::class, 'index'])->name('api.v1.attractions.index');
Route::get('/attractions/{attraction:slug}', [AttractionController::class, 'show'])->name('api.v1.attractions.show');
Route::get('/articles/{article:slug}/reviews', [ArticleReviewController::class, 'index'])->name('api.v1.articles.reviews.index');
Route::post('/articles/{article:slug}/reviews', [ArticleReviewController::class, 'store'])->name('api.v1.articles.reviews.store');
Route::get('/hotel-types', [HotelTypeController::class, 'index'])->name('api.v1.hotel-types.index');
Route::get('/amenity-categories', [AmenityCategoryController::class, 'index'])->name('api.v1.amenity-categories.index');
Route::get('/amenities', [AmenityController::class, 'index'])->name('api.v1.amenities.index');
Route::get('/hotels', [HotelController::class, 'index'])->name('api.v1.hotels.index');
Route::get('/hotels/{hotel:slug}', [HotelController::class, 'show'])->name('api.v1.hotels.show');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('api.v1.rooms.show');
Route::get('/meal-plans/{mealPlan}/calendar', [PricingController::class, 'calendar'])->name('api.v1.meal-plans.calendar');
Route::get('/meal-plans/{mealPlan}/quote', [PricingController::class, 'quote'])->name('api.v1.meal-plans.quote');
Route::get('/hotels/{hotel:slug}/reviews', [HotelReviewController::class, 'index'])->name('api.v1.hotels.reviews.index');
Route::post('/hotels/{hotel:slug}/reviews', [HotelReviewController::class, 'store'])->name('api.v1.hotels.reviews.store');

Route::post('/admin/auth/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.v1.admin.auth.login');

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'role:admin', \App\Http\Middleware\EnsurePrimaryAdmin::class])
    ->name('api.v1.admin.')
    ->group(function () {
        Route::get('/site-settings', [\App\Http\Controllers\Api\V1\Admin\SiteSettingsController::class, 'show'])->name('api.v1.admin.site-settings.show');
        Route::patch('/site-settings', [\App\Http\Controllers\Api\V1\Admin\SiteSettingsController::class, 'update'])->name('api.v1.admin.site-settings.update');
        Route::post('/site-settings/{collection}', [\App\Http\Controllers\Api\V1\Admin\SiteSettingsController::class, 'upload'])->whereIn('collection', ['logo', 'favicon'])->name('api.v1.admin.site-settings.upload');
        Route::delete('/site-settings/{collection}', [\App\Http\Controllers\Api\V1\Admin\SiteSettingsController::class, 'delete'])->whereIn('collection', ['logo', 'favicon'])->name('api.v1.admin.site-settings.delete');
        Route::get('/contact-messages', [\App\Http\Controllers\Api\V1\Admin\ContactMessageController::class, 'index'])->name('api.v1.admin.contact-messages.index');
        Route::get('/contact-messages/{contactMessage}', [\App\Http\Controllers\Api\V1\Admin\ContactMessageController::class, 'show'])->name('api.v1.admin.contact-messages.show');
        Route::patch('/contact-messages/{contactMessage}', [\App\Http\Controllers\Api\V1\Admin\ContactMessageController::class, 'update'])->name('api.v1.admin.contact-messages.update');
        Route::delete('/contact-messages/{contactMessage}', [\App\Http\Controllers\Api\V1\Admin\ContactMessageController::class, 'destroy'])->name('api.v1.admin.contact-messages.destroy');
        Route::get('/articles/{article}/views', [\App\Http\Controllers\Api\V1\Admin\ArticleViewController::class, 'show'])->name('api.v1.admin.articles.views.show');

        Route::post('/banners/{banner}/image', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'storeBanner'])->name('banners.image.store');
        Route::delete('/banners/{banner}/image', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'deleteBanner'])->name('banners.image.destroy');
        Route::post('/story-groups/{story_group}/cover', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'storeCover'])->name('story-groups.cover.store');
        Route::delete('/story-groups/{story_group}/cover', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'deleteCover'])->name('story-groups.cover.destroy');
        Route::post('/story-groups/{story_group}/items/{story_item}/media', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'storeItem'])->name('story-groups.items.media.store');
        Route::delete('/story-groups/{story_group}/items/{story_item}/media', [\App\Http\Controllers\Api\V1\Admin\PromoMediaController::class, 'deleteItem'])->name('story-groups.items.media.destroy');
        Route::apiResource('banners', \App\Http\Controllers\Api\V1\Admin\BannerController::class);
        Route::apiResource('story-groups', \App\Http\Controllers\Api\V1\Admin\StoryGroupController::class)->parameters(['story-groups' => 'story_group']);
        Route::apiResource('story-groups.items', \App\Http\Controllers\Api\V1\Admin\StoryItemController::class)->parameters(['story-groups' => 'story_group', 'items' => 'story_item']);
        Route::post('/seo/static-pages/{key}/og-image', [SeoMetadataController::class, 'uploadStaticImage'])->name('seo.static-image.store');
        Route::delete('/seo/static-pages/{key}/og-image', [SeoMetadataController::class, 'deleteStaticImage'])->name('seo.static-image.destroy');
        Route::get('/seo/{type}/{key}', [SeoMetadataController::class, 'show'])->name('seo.show');
        Route::put('/seo/{type}/{key}', [SeoMetadataController::class, 'update'])->name('seo.update');
        Route::delete('/seo/{type}/{key}', [SeoMetadataController::class, 'destroy'])->name('seo.destroy');
        Route::post('/auth/logout', [AdminAuthController::class, 'logout'])->name('auth.logout');
        Route::get('/auth/me', [AdminAuthController::class, 'me'])->name('auth.me');
        Route::get('/auth/sessions', [AdminAuthController::class, 'sessions'])->name('auth.sessions.index');
        Route::delete('/auth/sessions/{session}', [AdminAuthController::class, 'revokeSession'])->name('auth.sessions.destroy');
        Route::post('/auth/logout-all', [AdminAuthController::class, 'logoutAll'])->name('auth.logout-all');
        Route::patch('/auth/change-password', [AdminAuthController::class, 'changePassword'])->middleware('throttle:5,1')->name('auth.change-password');

        Route::get('/faq-bank/{scope}/items', [FaqBankItemController::class, 'index'])->name('faq-bank.items.index');
        Route::post('/faq-bank/{scope}/items', [FaqBankItemController::class, 'store'])->name('faq-bank.items.store');
        Route::get('/faq-bank/{scope}/items/{item}', [FaqBankItemController::class, 'show'])->name('faq-bank.items.show');
        Route::patch('/faq-bank/{scope}/items/{item}', [FaqBankItemController::class, 'update'])->name('faq-bank.items.update');
        Route::delete('/faq-bank/{scope}/items/{item}', [FaqBankItemController::class, 'destroy'])->name('faq-bank.items.destroy');

        Route::get('/faqs/site', [FaqOwnerController::class, 'showSite'])->name('faqs.site.show');
        Route::put('/faqs/site/bank-items', [FaqOwnerController::class, 'replaceSiteBankItems'])->name('faqs.site.bank-items.replace');
        Route::post('/faqs/site/custom', [FaqOwnerController::class, 'storeSiteCustom'])->name('faqs.site.custom.store');
        Route::patch('/faqs/site/custom/{faq}', [FaqOwnerController::class, 'updateSiteCustom'])->name('faqs.site.custom.update');
        Route::delete('/faqs/site/custom/{faq}', [FaqOwnerController::class, 'destroySiteCustom'])->name('faqs.site.custom.destroy');
        Route::get('/faqs/{scope}/{owner}', [FaqOwnerController::class, 'show'])->where('scope', 'hotel|city|province|landing|article')->name('faqs.owner.show');
        Route::put('/faqs/{scope}/{owner}/bank-items', [FaqOwnerController::class, 'replaceBankItems'])->where('scope', 'hotel|city|province|landing|article')->name('faqs.owner.bank-items.replace');
        Route::post('/faqs/{scope}/{owner}/custom', [FaqOwnerController::class, 'storeCustom'])->where('scope', 'hotel|city|province|landing|article')->name('faqs.owner.custom.store');
        Route::patch('/faqs/{scope}/{owner}/custom/{faq}', [FaqOwnerController::class, 'updateCustom'])->where('scope', 'hotel|city|province|landing|article')->name('faqs.owner.custom.update');
        Route::delete('/faqs/{scope}/{owner}/custom/{faq}', [FaqOwnerController::class, 'destroyCustom'])->where('scope', 'hotel|city|province|landing|article')->name('faqs.owner.custom.destroy');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::apiResource('cities', AdminCityController::class);
        Route::apiResource('provinces', AdminProvinceController::class);
        Route::apiResource('hotel-types', AdminHotelTypeController::class);
        Route::apiResource('streets', AdminStreetController::class);
        Route::apiResource('amenity-categories', AdminAmenityCategoryController::class);
        Route::apiResource('amenities', AdminAmenityController::class);
        Route::post('/amenities/{amenity}/image', [\App\Http\Controllers\Api\V1\Admin\AmenityImageController::class, 'store'])->name('amenities.image.store');
        Route::delete('/amenities/{amenity}/image', [\App\Http\Controllers\Api\V1\Admin\AmenityImageController::class, 'destroy'])->name('amenities.image.destroy');
        Route::apiResource('landing-categories', AdminLandingCategoryController::class);
        Route::apiResource('landings', AdminLandingController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::apiResource('article-categories', AdminArticleCategoryController::class);
        Route::apiResource('attraction-categories', AdminAttractionCategoryController::class)->parameters(['attraction-categories' => 'attraction_category']);
        Route::apiResource('attractions', AdminAttractionController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::post('/attractions/{attraction}/featured-image', [AdminAttractionController::class, 'storeFeaturedImage'])->name('attractions.featured-image.store');
        Route::delete('/attractions/{attraction}/featured-image', [AdminAttractionController::class, 'deleteFeaturedImage'])->name('attractions.featured-image.destroy');
        Route::post('/attractions/{attraction}/gallery', [AdminAttractionController::class, 'storeGallery'])->name('attractions.gallery.store');
        Route::put('/attractions/{attraction}/gallery/order', [AdminAttractionController::class, 'reorderGallery'])->name('attractions.gallery.reorder');
        Route::delete('/attractions/{attraction}/gallery/{media}', [AdminAttractionController::class, 'deleteGalleryMedia'])->name('attractions.gallery.destroy');
        Route::put('/hotels/{hotel}/attractions', [HotelAttractionController::class, 'replace'])->name('hotels.attractions.replace');
        Route::apiResource('articles', AdminArticleController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::put('/articles/{article}/hotels', [AdminArticleController::class, 'replaceHotels'])->name('articles.hotels.replace');
        Route::put('/articles/{article}/landings', [AdminArticleController::class, 'replaceLandings'])->name('articles.landings.replace');
        Route::post('/articles/{article}/featured-image', [AdminArticleController::class, 'storeFeaturedImage'])->name('articles.featured-image.store');
        Route::delete('/articles/{article}/featured-image', [AdminArticleController::class, 'deleteFeaturedImage'])->name('articles.featured-image.destroy');
        Route::post('/articles/{article}/content-media', [AdminArticleController::class, 'storeContentMedia'])->name('articles.content-media.store');
        Route::delete('/articles/{article}/content-media/{media}', [AdminArticleController::class, 'deleteContentMedia'])->name('articles.content-media.destroy');
        Route::get('/article-reviews', [AdminArticleReviewController::class, 'all'])->name('article-reviews.index');
        Route::get('/article-reviews/{review}', [AdminArticleReviewController::class, 'show'])->name('article-reviews.show');
        Route::patch('/article-reviews/{review}', [AdminArticleReviewController::class, 'update'])->name('article-reviews.update');
        Route::delete('/article-reviews/{review}', [AdminArticleReviewController::class, 'destroy'])->name('article-reviews.destroy');
        Route::get('/articles/{article}/reviews', [AdminArticleReviewController::class, 'index'])->name('articles.reviews.index');
        Route::patch('/articles/{article}/reviews/{review}', [AdminArticleReviewController::class, 'updateForArticle'])->name('articles.reviews.update');
        Route::put('/landings/{landing}/hotels', [AdminLandingController::class, 'replaceHotels'])->name('landings.hotels.replace');
        Route::post('/landings/{landing}/featured-image', [AdminLandingController::class, 'storeFeaturedImage'])->name('landings.featured-image.store');
        Route::delete('/landings/{landing}/featured-image', [AdminLandingController::class, 'deleteFeaturedImage'])->name('landings.featured-image.destroy');
        Route::apiResource('hotels', AdminHotelController::class)->only(['index', 'show', 'store', 'update']);
        Route::get('/meal-plan-types', [MealPlanTypeController::class, 'index'])->name('meal-plan-types.index');

        Route::post('/provinces/{province}/featured-image', [PresentationMediaController::class, 'provinceImage'])->name('provinces.featured-image.store');
        Route::delete('/provinces/{province}/featured-image', [PresentationMediaController::class, 'deleteProvinceImage'])->name('provinces.featured-image.destroy');
        Route::post('/cities/{city}/featured-image', [PresentationMediaController::class, 'cityImage'])->name('cities.featured-image.store');
        Route::delete('/cities/{city}/featured-image', [PresentationMediaController::class, 'deleteCityImage'])->name('cities.featured-image.destroy');
        Route::post('/hotels/{hotel}/featured-image', [PresentationMediaController::class, 'hotelImage'])->name('hotels.featured-image.store');
        Route::delete('/hotels/{hotel}/featured-image', [PresentationMediaController::class, 'deleteHotelImage'])->name('hotels.featured-image.destroy');
        Route::post('/hotels/{hotel}/intro-video', [PresentationMediaController::class, 'hotelVideo'])->name('hotels.intro-video.store');
        Route::post('/hotels/{hotel}/intro-video-poster', [PresentationMediaController::class, 'hotelVideoPoster'])->name('hotels.intro-video-poster.store');
        Route::delete('/hotels/{hotel}/intro-video-poster', [PresentationMediaController::class, 'deleteHotelVideoPoster'])->name('hotels.intro-video-poster.destroy');
        Route::post('/hotels/{hotel}/rooms/{room}/featured-image', [PresentationMediaController::class, 'roomImage'])->name('hotels.rooms.featured-image.store');
        Route::delete('/hotels/{hotel}/rooms/{room}/featured-image', [PresentationMediaController::class, 'deleteRoomImage'])->name('hotels.rooms.featured-image.destroy');
        Route::delete('/hotels/{hotel}/intro-video', [PresentationMediaController::class, 'deleteHotelVideo'])->name('hotels.intro-video.destroy');

        Route::get('/hotels/{hotel}/rooms', [HotelRoomController::class, 'index'])->name('hotels.rooms.index');
        Route::post('/hotels/{hotel}/rooms', [HotelRoomController::class, 'store'])->name('hotels.rooms.store');
        Route::get('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'show'])->name('hotels.rooms.show');
        Route::put('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'update'])->name('hotels.rooms.update');
        Route::patch('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'update'])->name('hotels.rooms.patch');
        Route::delete('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'destroy'])->name('hotels.rooms.destroy');

        Route::get('/hotels/{hotel}/rooms/{room}/meal-plans', [RoomMealPlanController::class, 'index'])->name('hotels.rooms.meal-plans.index');
        Route::post('/hotels/{hotel}/rooms/{room}/meal-plans', [RoomMealPlanController::class, 'store'])->name('hotels.rooms.meal-plans.store');
        Route::get('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'show'])->name('hotels.rooms.meal-plans.show');
        Route::put('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'update'])->name('hotels.rooms.meal-plans.update');
        Route::patch('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'update'])->name('hotels.rooms.meal-plans.patch');
        Route::delete('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'destroy'])->name('hotels.rooms.meal-plans.destroy');

        Route::get('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices', [DailyPriceController::class, 'index'])->name('hotels.rooms.meal-plans.daily-prices.index');
        Route::patch('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk', [DailyPriceController::class, 'bulkUpdate'])->name('hotels.rooms.meal-plans.daily-prices.bulk-update');
        Route::delete('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk', [DailyPriceController::class, 'bulkDestroy'])->name('hotels.rooms.meal-plans.daily-prices.bulk-destroy');
        Route::patch('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}', [DailyPriceController::class, 'update'])->name('hotels.rooms.meal-plans.daily-prices.update');
        Route::delete('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}', [DailyPriceController::class, 'destroy'])->name('hotels.rooms.meal-plans.daily-prices.destroy');

        Route::apiResource('hotels.child-age-ranges', ChildAgeRangeController::class)->parameters(['child-age-ranges' => 'ageRange']);

        Route::post('/hotels/{hotel}/amenities/{amenity}', [HotelAmenityController::class, 'attachHotel'])->name('hotels.amenities.attach');
        Route::delete('/hotels/{hotel}/amenities/{amenity}', [HotelAmenityController::class, 'detachHotel'])->name('hotels.amenities.detach');

        Route::get('/hotels/{hotel}/policies', [HotelPolicyController::class, 'index'])->name('hotels.policies.index');
        Route::post('/hotels/{hotel}/policies', [HotelPolicyController::class, 'store'])->name('hotels.policies.store');
        Route::get('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'show'])->name('hotels.policies.show');
        Route::put('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'update'])->name('hotels.policies.update');
        Route::patch('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'update'])->name('hotels.policies.patch');
        Route::delete('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'destroy'])->name('hotels.policies.destroy');

        Route::get('/hotels/{hotel}/gallery/categories', [HotelGalleryController::class, 'categories'])->name('hotels.gallery.categories.index');
        Route::post('/hotels/{hotel}/gallery/categories', [HotelGalleryController::class, 'storeCategory'])->name('hotels.gallery.categories.store');
        Route::get('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'showCategory'])->name('hotels.gallery.categories.show');
        Route::put('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'updateCategory'])->name('hotels.gallery.categories.update');
        Route::patch('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'updateCategory'])->name('hotels.gallery.categories.patch');
        Route::delete('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'destroyCategory'])->name('hotels.gallery.categories.destroy');
        Route::get('/hotels/{hotel}/gallery/media', [HotelGalleryController::class, 'index'])->name('hotels.gallery.media.index');
        Route::post('/hotels/{hotel}/gallery/media', [HotelGalleryController::class, 'store'])->name('hotels.gallery.media.store');
        Route::put('/hotels/{hotel}/gallery/media/order', [HotelGalleryController::class, 'reorder'])->name('hotels.gallery.media.reorder');
        Route::delete('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'destroy'])->name('hotels.gallery.media.destroy');
        Route::patch('/hotels/{hotel}/gallery/media/{media}/category', [HotelGalleryController::class, 'updateMediaCategory'])->name('hotels.gallery.media.category.patch');
        Route::patch('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'updateMedia'])->name('hotels.gallery.media.patch');
        Route::post('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'attach'])->name('hotels.gallery.media.attach');
        Route::delete('/gallery/media/{media}', [HotelGalleryController::class, 'destroyUnusedMedia'])->name('gallery.media.destroy');

        Route::get('/hotels/{hotel}/reviews', [AdminHotelReviewController::class, 'index'])->name('hotels.reviews.index');
        Route::patch('/hotels/{hotel}/reviews/{review}', [AdminHotelReviewController::class, 'update'])->name('hotels.reviews.update');
        Route::get('/hotel-reviews', [AdminHotelReviewController::class, 'all'])->name('hotel-reviews.index');
        Route::get('/hotel-reviews/{review}', [AdminHotelReviewController::class, 'show'])->name('hotel-reviews.show');
        Route::patch('/hotel-reviews/{review}', [AdminHotelReviewController::class, 'updateAny'])->name('hotel-reviews.update');
        Route::delete('/hotel-reviews/{review}', [AdminHotelReviewController::class, 'destroy'])->name('hotel-reviews.destroy');
    });
