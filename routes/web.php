<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\Admin\ChooseUsController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\LeadershipController;


use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ServiceTitleController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\Admin\PropertyImageController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\PropertyFeatureController;
use App\Http\Controllers\Admin\TrendingController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\JobOpeningController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\CareerSectionController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\Admin\PropertyBannerController;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogBannerController;
use App\Http\Controllers\Admin\PropertyEnquiryListController;
use App\Http\Controllers\Admin\CultureController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\ServiceBannerController;

use App\Http\Controllers\CareerController;
use App\Http\Controllers\PropertyEnquiryController;
use App\Http\Controllers\PromotionalPropertyController;
use App\Http\Controllers\PromotionalPropertyEnquiryController;
use App\Http\Controllers\Admin\PromotionalPropertyController as AdminPromotionalPropertyController;
use App\Http\Controllers\Admin\PromotionalPropertyEnquiryController as AdminPromotionalPropertyEnquiryController;

use Illuminate\Support\Facades\Artisan;

Route::get('/clear-cache', function() {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return redirect()->back()->with('success', 'Cache cleared successfully!');
});


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/properties', [HomeController::class, 'property'])->name('property');
Route::get('/service', [HomeController::class, 'service'])->name('service');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/promotional-properties', [PromotionalPropertyController::class, 'show'])->name('promotional-properties.index');
Route::post('/promotional-properties/{slug}/enquiry', [PromotionalPropertyEnquiryController::class, 'store'])->name('promotional-properties.enquiry.store');
Route::get('/promotional-properties/{slug}', [PromotionalPropertyController::class, 'show'])->name('promotional-properties.show');

Route::get('/property-suggestions', [HomeController::class, 'getSuggestions'])->name('property.suggestions');


Route::get('/blogs', [HomeController::class, 'bloglist'])->name('blog.index');
Route::get('/blog/{slug}', [HomeController::class, 'blogpage'])->name('blog.detail');


// Route::get('/careerpage', [HomeController::class, 'careerpage'])->name('careerpage');

 Route::get('/properties/{slug}', [PropertyController::class, 'show'])
     ->name('properties.show');


Route::post('/enquiry-store', [HomeController::class, 'storeEnquiry'])->name('enquiry.store');

Route::post('/contact-us', [HomeController::class, 'storeContact'])->name('contact.store');

Route::get('/careers', [CareerController::class, 'index'])->name('careerpage');
Route::post('/careers/apply', [CareerController::class, 'apply'])->name('careers.apply');

Route::post('/property-enquiry/submit', [PropertyEnquiryController::class, 'store'])->name('property.enquiry.store');


Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/promotional-properties', [AdminPromotionalPropertyController::class, 'index'])->name('promotional_properties.index');
    Route::get('/promotional-properties-enquiries', [AdminPromotionalPropertyEnquiryController::class, 'index'])->name('promotional_properties.enquiries');
    Route::get('/promotional-properties/create', [AdminPromotionalPropertyController::class, 'create'])->name('promotional_properties.create');
    Route::post('/promotional-properties', [AdminPromotionalPropertyController::class, 'update'])->name('promotional_properties.store');
    Route::post('/promotional-properties/amenity-icons', [AdminPromotionalPropertyController::class, 'storeAmenityIcon'])->name('promotional_properties.amenity_icons.store');
    Route::get('/promotional-properties/cities/{countryId}', [AdminPromotionalPropertyController::class, 'cities'])->name('promotional_properties.cities');
    Route::get('/promotional-properties/states/{countryId}', [AdminPromotionalPropertyController::class, 'states'])->name('promotional_properties.states');
    Route::get('/promotional-properties/state-cities/{stateId}', [AdminPromotionalPropertyController::class, 'stateCities'])->name('promotional_properties.state_cities');
    Route::get('/promotional-properties/{id}', [AdminPromotionalPropertyController::class, 'show'])->name('promotional_properties.show');
    Route::get('/promotional-properties/{id}/edit', [AdminPromotionalPropertyController::class, 'edit'])->name('promotional_properties.edit');
    Route::delete('/promotional-properties/{id}/slider-images/{index}', [AdminPromotionalPropertyController::class, 'removeSliderImage'])->name('promotional_properties.slider_images.destroy');
    Route::put('/promotional-properties/{id}', [AdminPromotionalPropertyController::class, 'update'])->name('promotional_properties.update');
    Route::patch('/promotional-properties/{id}/status', [AdminPromotionalPropertyController::class, 'status'])->name('promotional_properties.status');
    Route::delete('/promotional-properties/{id}', [AdminPromotionalPropertyController::class, 'destroy'])->name('promotional_properties.destroy');

    // Public Admin Routes (No Auth)
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

   

    // Protected Admin Routes (Auth Required)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', function () {
          

            return view('admin.dashboard');
        })->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('admin.profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('admin.profile.update');

    // Route::get('/hero', [HeroController::class, 'form'])->name('hero.form');
    // Route::post('/hero/save', [HeroController::class, 'save'])->name('hero.save');
    
    Route::get('/hero', [HeroController::class, 'index'])->name('hero.form');
    Route::get('/hero/create', [HeroController::class, 'create'])->name('hero.create');
    Route::post('/hero/store', [HeroController::class, 'store'])->name('hero.store');
    Route::get('/hero/edit/{id}', [HeroController::class, 'edit'])->name('hero.edit');
    Route::put('/hero/update/{id}', [HeroController::class, 'update'])->name('hero.update');
    Route::delete('/hero/delete/{id}', [HeroController::class, 'destroy'])->name('hero.destroy');
    Route::get('/hero/status/{id}', [HeroController::class, 'toggleStatus'])->name('hero.status');

     Route::get('/aboutus', [AboutUsController::class, 'form'])->name('admin.aboutus.form');

    // Save or update About Us
    Route::post('/aboutus/save', [AboutUsController::class, 'save'])->name('admin.aboutus.save');

     Route::get('/milestones', [MilestoneController::class, 'form'])->name('admin.milestones.form');

    // Save or update the Milestones
    Route::post('/milestones/save', [MilestoneController::class, 'save'])->name('admin.milestones.save');

    //locations
    Route::post('locations/{id}/restore', [LocationController::class, 'restore'])->name('locations.restore');
    Route::delete('locations/{id}/force-delete', [LocationController::class, 'forceDelete'])->name('locations.forceDelete');
    
    // Resource route
    Route::resource('locations', LocationController::class);
    Route::post('/get-states-by-country', [App\Http\Controllers\Admin\LocationController::class, 'getStates'])->name('get.states');
    Route::post('/get-locations-by-state', [App\Http\Controllers\Admin\LocationController::class, 'getLocations'])->name('get.locations');
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {

     Route::get('/chooseus', [ChooseUsController::class, 'index'])->name('chooseus.index');

    // Single form handles both create and edit
    Route::get('/chooseus/form/{id?}', [ChooseUsController::class, 'form'])->name('chooseus.form');

    Route::post('/chooseus/store', [ChooseUsController::class, 'store'])->name('chooseus.store');
    Route::post('/chooseus/{id}/update', [ChooseUsController::class, 'update'])->name('chooseus.update');
    Route::delete('/chooseus/{id}/delete', [ChooseUsController::class, 'destroy'])->name('chooseus.destroy');

    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::post('/about', [AboutController::class, 'update'])->name('about.update');

    Route::get('/leadership', [LeadershipController::class, 'edit'])->name('leadership.edit');
    Route::post('/leadership', [LeadershipController::class, 'update'])->name('leadership.update');



    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
    Route::post('/partners/save', [PartnerController::class, 'save'])->name('partners.save');
    Route::delete('/partners/{id}', [PartnerController::class, 'destroy'])->name('partners.destroy');
    Route::patch('/partners/toggle/{id}', [PartnerController::class, 'toggleActive'])->name('partners.toggle');


    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('reviews/{id}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

 Route::get('/service-title', [ServiceTitleController::class, 'edit'])
        ->name('service-title.edit');

    Route::post('/service-title/update', [ServiceTitleController::class, 'update'])
        ->name('service-title.update');

      
    Route::get('properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('properties/store', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('properties/edit/{id}', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('properties/update/{id}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('properties/delete/{id}', [PropertyController::class, 'destroy'])->name('properties.delete');
    Route::post('properties/{id}/toggle-status', [PropertyController::class, 'toggleActive'])->name('properties.toggleStatus');


    Route::get('property-types', [PropertyTypeController::class, 'index'])
        ->name('property-types.index');

    Route::post('property-types/store', [PropertyTypeController::class, 'store'])
        ->name('property-types.store');

    Route::post('property-types/update/{id}', [PropertyTypeController::class, 'update'])
        ->name('property-types.update');

    Route::delete('property-types/{id}', [PropertyTypeController::class, 'destroy'])
        ->name('property-types.destroy');

        Route::post('property-images/store', [PropertyImageController::class, 'store'])
    ->name('property-images.store');

Route::delete('property-images/{id}', [PropertyImageController::class, 'destroy'])
    ->name('property-images.destroy');

    Route::post('property-images/{id}/primary', 
    [PropertyImageController::class, 'setPrimary'])->name('property-images.primary');

    // Property Video Update Route
Route::post('properties/{id}/update-video', [\App\Http\Controllers\Admin\PropertyController::class, 'updateVideo'])->name('properties.update-video');


  Route::post(
    'properties/{property}/amenities',
    [AmenityController::class, 'storeForProperty']
)->name('amenities.store');

Route::put(
    'amenities/{amenity}',
    [AmenityController::class, 'update']
)->name('amenities.update');

Route::delete(
    'properties/{property}/amenities/{amenity}',
    [AmenityController::class, 'destroy']
)->name('amenities.destroy');


Route::post(
    'properties/{property}/features',
    [PropertyFeatureController::class, 'storeForProperty']
)->name('features.store');

Route::post('properties/{id}/related', [PropertyFeatureController::class, 'updateRelated'])->name('properties.update-related');

Route::put(
    'features/{feature}',
    [PropertyFeatureController::class, 'update']
)->name('features.update');

Route::delete(
    'properties/{property}/features/{feature}',
    [PropertyFeatureController::class, 'destroy']
)->name('features.destroy');


Route::get('trending', [TrendingController::class, 'index'])->name('trending.index');
Route::post('trending', [TrendingController::class, 'store'])->name('trending.store');
Route::delete('trending/{id}', [TrendingController::class, 'destroy'])->name('trending.destroy');

Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
Route::delete('enquiries/{id}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
Route::delete('contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

Route::resource('services', ServiceController::class);
Route::post('services/toggle/{id}', [ServiceController::class, 'toggleStatus'])->name('services.toggle');


    Route::get('/service-banner', [ServiceBannerController::class, 'index'])->name('service_banner.index');
    Route::post('/service-banner', [ServiceBannerController::class, 'store'])->name('service_banner.store');
    Route::put('/service-banner/{id}', [ServiceBannerController::class, 'update'])->name('service_banner.update');
    Route::delete('/service-banner/{id}', [ServiceBannerController::class, 'destroy'])->name('service_banner.destroy');



Route::get('/contact-page', [ContactPageController::class, 'index'])->name('contact.index');
Route::post('/contact-page/store', [ContactPageController::class, 'store'])->name('contact.store');

Route::get('/property-banner', [PropertyBannerController::class, 'index'])->name('property_banner.index');
Route::post('/property-banner/store', [PropertyBannerController::class, 'store'])->name('property_banner.store');

Route::get('/about-page', [AboutPageController::class, 'index'])->name('about.index');
Route::post('/about-page/store', [AboutPageController::class, 'store'])->name('about.store');

Route::resource('blogs', BlogController::class);

Route::resource('culture', CultureController::class)->only(['index', 'create', 'store', 'destroy']);

Route::get('/blog-banner', [BlogBannerController::class, 'index'])->name('blog_banner.index');
Route::post('/blog-banner/store', [BlogBannerController::class, 'store'])->name('blog_banner.store');


Route::get('/property-enquiries', [PropertyEnquiryListController::class, 'index'])->name('property_enquiries.index');
Route::delete('/property-enquiries/{id}', [PropertyEnquiryListController::class, 'destroy'])->name('property_enquiries.destroy');
Route::get('/property-enquiries/{id}', [PropertyEnquiryListController::class, 'show'])->name('property_enquiries.show');

Route::resource('jobs', JobOpeningController::class);
Route::post('jobs/toggle/{id}', [JobOpeningController::class, 'toggleStatus'])->name('jobs.toggle');

Route::get('/career', [CareerSectionController::class, 'index'])->name('career.index');
Route::post('/career/store', [CareerSectionController::class, 'store'])->name('career.store');


Route::resource('countries', CountryController::class);
Route::resource('states', StateController::class);


// Settings Routes
Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');


Route::get('applications', [JobApplicationController::class, 'index'])->name('applications.index');
Route::get('applications/download/{id}', [JobApplicationController::class, 'download'])->name('applications.download');
Route::delete('applications/{id}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');

});

Route::prefix('admin/team')->name('admin.team.')->group(function () {
    Route::get('/', [TeamController::class, 'index'])->name('index');
    Route::post('/save-section', [TeamController::class, 'saveSection'])->name('saveSection');

   // For add new member
Route::post('/member', [TeamController::class, 'saveMember'])->name('saveMember');

// For update existing member
Route::post('/member/{id}', [TeamController::class, 'saveMember'])->name('updateMember');

    Route::get('/edit/{id}', [TeamController::class, 'index'])->name('editMember'); // opens edit in index
    Route::delete('/delete/{id}', [TeamController::class, 'deleteMember'])->name('deleteMember');


});


Route::post('/get-states-by-country', [App\Http\Controllers\Admin\LocationController::class, 'getStates'])->name('get.states');
Route::post('/get-locations-by-state', [App\Http\Controllers\Admin\LocationController::class, 'getLocations'])->name('get.locations');
