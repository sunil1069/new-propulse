<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerPanel\Auth\CustomerLoginController;
use App\Http\Controllers\Auth\PasswordSetupController;
use App\Http\Controllers\CustomerPanel\Auth\CustomerPasswordSetupController;
use App\Http\Controllers\CustomerPanel\Auth\CustomerResetPasswordController;
use App\Http\Controllers\CustomerPanel\Auth\CustomerRegisterController;
use App\Http\Controllers\CustomerPanel\CustomerDashboardController;
use App\Http\Controllers\CustomerPanel\CustomerProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\Admin\AgentController as AdminAgentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\PropertySettingController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\LandingPage\PublicLeadController;
use App\Http\Controllers\LandingPage\LandingPageController;
use App\Http\Controllers\LandingPage\ContactUsController;
use App\Http\Controllers\LandingPage\SearchController;
use App\Http\Controllers\LandingPage\PublicArticleController;
use App\Livewire\ServiceManager;
use App\Livewire\AdvertisementManager;
use App\Livewire\ServicePackageManager;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\PropertyWizardController;
use App\Http\Controllers\Admin\PropertyWizardController as AdminPropertyWizardController;
use App\Http\Controllers\AvailabilityController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\GuestMessagesController;
use App\Job\ExpireBookings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Controllers\Account\PersonalInfoController;
use App\Http\Controllers\Account\SecurityController;
use App\Http\Controllers\Account\PrivacyController;
use App\Http\Controllers\Account\NotificationSettingsController;
use App\Http\Controllers\Account\PaymentSettingsController;
use App\Http\Controllers\Account\LocalizationController;
use App\Http\Controllers\HomePageSectionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EarningsReportController;




        //------------ admin route 
Route::prefix('admin')->name('admin.')->group(function () {


    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::resource('roles', AdminRoleController::class);

    Route::middleware('auth:admin')->group(function () {
        Route::resource('properties', AdminPropertyController::class);
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::resource('user', AdminAgentController::class);
        Route::GET('/export-agents', [AdminAgentController::class, 'exportAgents'])->name('export-agents');
        Route::get('/orders', [AdminBookingController::class, 'bookingList'])->name('booking.list');
        Route::get('/orders/export/csv', [AdminBookingController::class, 'exportCsv'])->name('orders.export.csv');
        Route::get('/orders/export/excel', [AdminBookingController::class, 'adminExportBooking'])->name('orders.export.excel');
        Route::get('/orders/export/pdf', [AdminBookingController::class, 'exportPdf'])->name('orders.export.pdf');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('transactions', [AdminTransactionController::class, 'transaction'])
        ->name('transactions'); 
        Route::POST('delete-agent-img', [AdminAgentController::class, 'deleteAgentImage']);

    Route::prefix('listings/edit')
            ->name('listings.edit.')
            ->group(function () {

                Route::get('step-1/{property}', [AdminPropertyWizardController::class, 'editStep1'])->name('step1');
                Route::post('update-step-1/{property}', [AdminPropertyWizardController::class, 'updateStep1'])->name('storeStep1');

                Route::get('step-2/{property}', [AdminPropertyWizardController::class, 'editStep2'])->name('step2');
                Route::post('update-step-2/{property}', [AdminPropertyWizardController::class, 'updateStep2'])->name('storeStep2');

                Route::get('step-3/{property}', [AdminPropertyWizardController::class, 'editStep3'])->name('step3');
                Route::post('update-step-3/{property}', [AdminPropertyWizardController::class, 'updateStep3'])->name('storeStep3');

                Route::get('step-4/{property}', [AdminPropertyWizardController::class, 'editStep4'])->name('step4');
                Route::post('update-step-4/{property}', [AdminPropertyWizardController::class, 'updateStep4'])->name('storeStep4');

                Route::get('step-5/{property}', [AdminPropertyWizardController::class, 'editStep5'])->name('step5');
                Route::post('update-step-5/{property}', [AdminPropertyWizardController::class, 'updateStep5'])->name('storeStep5');

                Route::get('step-6/{property}', [AdminPropertyWizardController::class, 'editStep6'])->name('step6');
                Route::post('update-step-6/{property}', [AdminPropertyWizardController::class, 'updateStep6'])->name('storeStep6');
            });    
    
     });
     Route::delete('/property-gallery/{id}', [AdminPropertyWizardController::class, 'deleteGalleryImage'])->name('property.gallery.delete');
     Route::post('/listings/upload-temp-image', [AdminPropertyWizardController::class, 'uploadTempImage'])->name('listings.uploadTempImage');
    


});


Route::middleware('auth')->prefix('account')->name('account.')->group(function () {

    // Personal info
    Route::get('/personal-information', [PersonalInfoController::class,'edit'])
        ->name('personal.edit');
    Route::post('/personal-information/profile', [PersonalInfoController::class,'updateProfile'])
        ->name('personal.profile.update');
    Route::post('/personal-information/identity', [PersonalInfoController::class,'updateIdentity'])
        ->name('personal.identity.update');
    Route::post('/personal-information/emergency', [PersonalInfoController::class,'updateEmergency'])
        ->name('personal.emergency.update');

    // Login & Security
    Route::get('/login-security', [SecurityController::class,'edit'])
        ->name('security.edit');
    Route::post('/login-security/password', [SecurityController::class,'updatePassword'])
        ->name('security.password.update');
    Route::post('/login-security/deactivate', [SecurityController::class,'deactivate'])
        ->name('security.deactivate');

    // Privacy
    Route::get('/privacy', [PrivacyController::class,'edit'])
        ->name('privacy.edit');
    Route::post('/privacy', [PrivacyController::class,'update'])
        ->name('privacy.update');
        
    Route::post('/request-data', [PrivacyController::class, 'requestData'])
        ->name('request.data');

    Route::post('/delete-account', [PrivacyController::class, 'deleteAccount'])
        ->name('delete.account');

    // Notification
    Route::get('/notifications', [NotificationSettingsController::class,'edit'])
        ->name('notifications.edit');
    Route::post('/notifications', [NotificationSettingsController::class,'update'])
        ->name('notifications.update');

    // Payments
    Route::get('/payments', [PaymentSettingsController::class,'edit'])
        ->name('payments.edit');
    Route::post('/payments/payout-method', [PaymentSettingsController::class,'storePayoutMethod'])
        ->name('payments.payout.store');
    Route::post('/payments/payout', [PaymentSettingsController::class,'updatePayout'])
        ->name('payments.payout.update');
    Route::get('/payments/payout/setup', [PaymentSettingsController::class,'setupPayout'])
        ->name('payments.payout.setup');

    Route::post('/payments/service-fee', [PaymentSettingsController::class,'updateServiceFee'])
        ->name('payments.service-fee.update');
    Route::post('/payments/gift-coupon', [PaymentSettingsController::class,'storeGiftCoupon'])
        ->name('payments.gift-coupon.store');
    Route::get('/payments/manage', [PaymentSettingsController::class,'manage'])
        ->name('payments.manage');
    Route::post('/payments/methods/{paymentMethod}/default', [PaymentSettingsController::class,'setDefault'])
        ->name('payments.manage.set-default');
    Route::delete('/payments/methods/{paymentMethod}', [PaymentSettingsController::class,'destroy'])
        ->name('payments.manage.destroy');

    // Languages & Currency
    Route::get('/language-currency', [LocalizationController::class,'edit'])
        ->name('localization.edit');
    Route::post('/language-currency', [LocalizationController::class,'update'])
        ->name('localization.update');

    // Travel for work (later)
    // Route::get('/travel-for-work', [WorkTravelController::class,'edit'])
    //    ->name('work-travel.edit');
    // Route::post('/travel-for-work', [WorkTravelController::class,'update'])
    //    ->name('work-travel.update');
});


Route::get("/dashboardPage", function(){
   return View::make("apps.dashboardpage");
});

Route::get('/reports/earnings', [EarningsReportController::class, 'index'])
    ->name('reports.earnings');

Route::get('/earnings/export', [EarningsReportController::class, 'export'])
    ->name('earnings.export');



Route::get('/confirm-pay/{property}', [CheckoutController::class, 'show'])
    ->name('checkout.show');

Route::post('/payments/intents', [CheckoutController::class, 'createIntent'])
    ->name('payments.intents.create');

Route::get('/thank-you', [CheckoutController::class, 'thankyou'])
    ->name('payments.thankyou');

Route::get('/confirm-pay/extend/{booking}', [CheckoutController::class, 'extendShow'])
    ->name('checkout.extend');	

	Route::post('/booking/extend-payment', [BookingController::class, 'extensionConfirm'])->name('booking.extension-confirm');
	Route::post('/booking/update-pricing', [CheckoutController::class, 'updateGuestPricing'])
    ->name('booking.updateGuests');
	//Route::post('/update-guests', [CheckoutController::class, 'updateGuestPricing'])->name('booking.updateGuests');

//Route::post('/booking-extension-confirm', [BookingController::class, 'extensionConfirm']);


Route::middleware('auth:web')->group(function () {
	Route::resource('roles', RoleController::class);
	Route::resource('permissions', PermissionController::class);
	Route::resource('customers', CustomerController::class);
	Route::resource('agents', AgentController::class);
	Route::get('/home', [HomeController::class, 'index'])->name('home');
	Route::get('/index', [HomeController::class, 'index']);
	Route::get('/projects/create2', [PropertyController::class, 'create2'])->name('projects.create2');
	Route::get('/projects/edit2', [PropertyController::class, 'edit2'])->name('projects.edit2');
	Route::POST('/properties/store2', [PropertyController::class, 'store2'])->name('properties.store2');
	Route::POST('/properties/update2', [PropertyController::class, 'update2'])->name('properties.update2');
	Route::POST('delete-property-brochure', [PropertyController::class, 'deletePropertyBrochure']);
	Route::POST('delete-property-floor-plan', [PropertyController::class, 'deletePropertyFloorPlan']);
	Route::POST('delete-property-location-service', [PropertyController::class, 'deletePropertyLocationService']);
	Route::POST('delete-property-faq', [PropertyController::class, 'deletePropertyFaq']);
	Route::resource('properties', PropertyController::class);
	Route::resource('articles', ArticleController::class);
    Route::resource('settings', SettingController::class);
	Route::resource('email-templates', EmailTemplateController::class);
	Route::POST('email-templates/update', [EmailTemplateController::class, 'update'])->name('email-templates-update');
	Route::GET('properties-grid', [PropertyController::class, 'propertyGrid']);
	Route::POST('/properties/filter', [PropertyController::class, 'filter'])->name('properties.filter');
	Route::POST('delete-property-img', [PropertyController::class, 'deleteGalleryImage']);
	Route::POST('property-review', [PropertyController::class, 'propertyReview'])->name('property-review');
	Route::POST('delete-customer-img', [CustomerController::class, 'deleteCustomerImage']);
	Route::POST('delete-agent-img', [AgentController::class, 'deleteAgentImage']);
	Route::POST('delete-developer-img', [DeveloperController::class, 'deleteDeveloperImage']);
	Route::get('/property-settings/{section?}', [PropertySettingController::class, 'index'])->name('property.data');
	Route::post('/property-settings/{section}', [PropertySettingController::class, 'store'])->name('property.data.store');
	Route::delete('/property-settings/{section}/{id}', [PropertySettingController::class, 'destroy'])->name('property.data.delete');
	Route::put('/property-settings/{section}/{id}', [PropertySettingController::class, 'update'])->name('property.data.update');
	Route::get('/change-password', [UserController::class, 'changePasswordForm']);
	Route::post('/change-password', [UserController::class, 'changePassword']);
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::POST('/save-profile', [ProfileController::class, 'saveProfile'])->name('save-profile');
    Route::POST('/upload-profile-img', [ProfileController::class, 'uploadProfileImg'])->name('upload-profile-img');
	Route::post('/agent-set-password', [AgentController::class, 'agentSetPassword'])->name('agent-set-password');
	Route::post('/developer-set-password', [DeveloperController::class, 'developerSetPassword'])->name('developer-set-password');
	Route::post('/customer-set-password', [CustomerController::class, 'customerSetPassword'])->name('customer-set-password');
	Route::get('/subscribers', [NewsletterController::class, 'index'])->name('newsletter.subscribers.index');
	Route::delete('/newsletters/{id}', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');
	Route::POST('/article-publish', [ArticleController::class, 'publish'])->name('article-publish');
	Route::POST('delete-article-img', [ArticleController::class, 'deleteArticleImage']);
	Route::POST('delete-article-thumbnail', [ArticleController::class, 'deleteArticleThumbnail']);
    Route::POST('property-featured-listing', [PropertyController::class, 'propertyFeaturedListing'])->name('property-featured-listing');
	Route::POST('property-urgent-tag', [PropertyController::class, 'propertyUrgentTag'])->name('property-urgent-tag');
	Route::GET('service-lists', [ServiceController::class, 'serviceList'])->name('service-lists');
	Route::GET('purchased-services', [ServiceController::class, 'purchasedServices'])->name('purchased-services');
	Route::GET('purchased-service-details', [ServiceController::class, 'purchasedServiceDetails'])->name('purchased-service-details');
	Route::post('/services/checkout', [ServiceController::class, 'checkout'])->name('services.checkout');
	Route::get('/services/success', [ServiceController::class, 'success'])->name('services.success');
	Route::get('/services/cancel', [ServiceController::class, 'cancel'])->name('services.cancel');
	Route::POST('accept-lead-transfer-agreement', [LeadController::class, 'acceptLeadTransferAgreement'])->name('accept-lead-transfer-agreement');
	Route::GET('/export-agents', [AgentController::class, 'exportAgents'])->name('export-agents');
	Route::GET('/export-customers', [CustomerController::class, 'exportCustomers'])->name('export-customers');
	Route::GET('/export-developers', [DeveloperController::class, 'exportDevelopers'])->name('export-developers');
	Route::GET('/export-leads', [LeadController::class, 'exportLeads'])->name('export-leads');
	Route::GET('/contact-us-listing', [ContactUsController::class, 'index'])->name('contact-us-listing');
    Route::get('/homepage/sections', [HomePageSectionController::class, 'edit'])->name('homepage.sections.edit');
    Route::post('/homepage/sections', [HomePageSectionController::class, 'update'])->name('homepage.sections.update');
});

Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/', [LandingPageController::class, 'index']);

//------ guest route
Route::get('/guest-messages', [GuestMessagesController::class, 'index']);
Route::get('/guest-wishlist', [GuestController::class, 'wishlist']);
Route::get('/guest-bookings', [GuestController::class, 'bookings']);
Route::get('/guest-dashboard', [LandingPageController::class, 'dashboard']);
Route::get('/guest-profile', [CustomerProfileController::class, 'guestProfile']);
Route::post('/guest-profile-save', [CustomerProfileController::class, 'saveGuestProfile'])->name('guest-profile-save');
Route::get('/export-booking/{bookingId}', [BookingController::class, 'exportbooking'])->name('export-booking');
Route::get('/guest-account', [GuestController::class, 'guestAccount']);
Route::post('/guest-customerinfo-save', [GuestController::class, 'saveGuestInfo'])->name('guest-customerinfo-save');
Route::post('/customer/image', [GuestController::class, 'updateProfileImage'])->name('customer.profileupdateImage');	
Route::get('/guest-security', [GuestController::class, 'guestSecurity']);   
Route::post('/customer/update-password', [GuestController::class, 'updatePassword'])->name('customer.update.password');
Route::get('/guest-uploads', [GuestController::class, 'guestUploads']);
Route::post('/upload-id-proof', [GuestController::class, 'uploadIdProof'])->name('upload.id.proof');
Route::get('/guest-privacy', [GuestController::class, 'guestPrivacy']); 
Route::post('/guest-privacy-save', [GuestController::class, 'saveGuestPrivacy'])->name('guest-privacy-save');
Route::get('/guest-language', [GuestController::class, 'guestLanguage'])->name('guest-language');
Route::post('/guest-language-save', [GuestController::class, 'guestLanguageSave'])->name('guest-language-save');
Route::get('/about-us', [LandingPageController::class, 'aboutUs'])->name('about-us');
Route::get('/contact-us', [LandingPageController::class, 'contactUs'])->name('contact-us');
Route::get('/search', [LandingPageController::class, 'listing'])->name('search');
//Route::POST('/listing-filter', [LandingPageController::class, 'listingFilter'])->name('listing-filter');
Route::get('/terms-condition', [LandingPageController::class, 'termsCondition'])->name('terms-condition');
Route::get('/categories', [LandingPageController::class, 'categories'])->name('categories');
Route::get('/agents-list', [LandingPageController::class, 'agents'])->name('agents-list');
Route::get('/agencies-list', [LandingPageController::class, 'agencies'])->name('agencies-list');
Route::get('/categories/{slug}', [LandingPageController::class, 'categoriesType'])->name('categories-type');
Route::get('/properties-type/{slug}', [LandingPageController::class, 'propertiesType'])->name('properties-type');
Route::get('/properties-city/{slug}', [LandingPageController::class, 'propertiesCity'])->name('properties-city');
Route::GET('/properties/search', [LandingPageController::class, 'propertySearch'])->name('properties.search');
Route::GET('/agents/search', [LandingPageController::class, 'AgentSearch'])->name('agents.search');
Route::GET('/developers/search', [LandingPageController::class, 'DeveloperSearch'])->name('developers.search');
Route::GET('/project-details/{slug}', [LandingPageController::class, 'projectDetails'])->name('project-details');
Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::get('/set-password/{token}', [PasswordSetupController::class, 'showSetPasswordForm']);
Route::post('/set-password', [PasswordSetupController::class, 'setPassword'])->name('set-password.submit');
Route::post('/save-contact-us', [ContactUsController::class, 'store'])->name('save-contact-us');
Route::post('/lead-save', [PublicLeadController::class, 'store'])->name('lead-save');
Route::any('/emi-calculator', [PublicLeadController::class, 'emiCalculator'])->name('emi-calculator');
Route::post('/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');
Route::get('/news', [PublicArticleController::class, 'index'])->name('news.index');
Route::get('/news/{article}', [PublicArticleController::class, 'show'])->name('news.show');
Route::GET('get-sub-property-types', [PropertyController::class, 'getSubPropertyTypes'])->name('get-sub-property-types');
Route::POST('request-active-property', [PropertyController::class, 'requestActiveProperty'])->name('request-active-property');

Route::prefix('customer')->name('customer.')->group(function () {
	Route::get('/login', [CustomerLoginController::class, 'showLoginForm']);
	Route::post('login', [CustomerLoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [CustomerLoginController::class, 'logout'])->name('logout');
	Route::get('/set-password/{token}', [CustomerPasswordSetupController::class, 'showSetPasswordForm']);
	Route::post('/set-password', [CustomerPasswordSetupController::class, 'setPassword'])->name('set-password.submit');
	Route::get('forgot-password', [CustomerResetPasswordController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('forgot-password', [CustomerResetPasswordController::class, 'sendResetLinkEmail'])->name('forgot-password.submit');
    Route::get('reset-password/{token}', [CustomerResetPasswordController::class, 'showResetPasswordForm'])->name('reset-password');
    Route::post('reset-password', [CustomerResetPasswordController::class, 'resetPassword'])->name('reset-password.submit');
    Route::POST('register', [CustomerRegisterController::class, 'registers'])->name('register.submit');
	
	Route::middleware('auth:customer')->group(function () {
		Route::resource('properties', PropertyController::class);
		Route::get('/dashboard', [CustomerDashboardController::class, 'index']);
		Route::get('/profile', [CustomerProfileController::class, 'index']);
		Route::get('/change-password', [CustomerProfileController::class, 'changePasswordForm']);
		Route::post('/change-password', [CustomerProfileController::class, 'changePassword']);
		Route::post('/customer-save-profile', [CustomerProfileController::class, 'saveProfile'])->name('customer-save-profile');
		Route::POST('delete-property-img', [PropertyController::class, 'deleteGalleryImage']);
		Route::resource('leads', LeadController::class);
		Route::POST('accept-lead-transfer-agreement', [LeadController::class, 'acceptLeadTransferAgreement'])->name('accept-lead-transfer-agreement');
	});
});

Auth::routes();
Route::get('/verify-email', [RegisterController::class, 'showVerifyForm'])->name('verify.email.form');
Route::post('/verify-email', [RegisterController::class, 'verifyEmail'])->name('verify.email');




Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');

    return "All caches cleared successfully!";
});


// -------------message box route 
Route::get("/messages", [MessagesController::class, 'index']);
Route::get('/chat/messages/{userId}', [MessagesController::class, 'getMessages']);
Route::post('/chat/send', [MessagesController::class, 'sendMessage']);
Route::get('/chat/history/{userId}', [MessagesController::class, 'history']);
Route::get('/chat/new-messages/{user}', [MessagesController::class, 'newMessages']);
Route::get('/booking/reservation-details/{bookingid}', [MessagesController::class, 'bookingDetails']);
Route::get('/chat/search', [MessagesController::class, 'search'])->name('chat.search');
Route::post('/chat/send/guest', [GuestMessagesController::class, 'sendMessage'])
        ->name('guest.chat.send');

    Route::get('/chat/guest/history/{userId}', [GuestMessagesController::class, 'history'])
        ->name('guest.chat.history');
   Route::get('/chat/guest/new-messages/{user}', [GuestMessagesController::class, 'newMessages'])
        ->name('guest.chat.new-messages');     

Route::get('/chat/contacts/available', [MessagesController::class, 'availableContacts']);  
Route::post('/chat/contacts/add', [MessagesController::class, 'addContact']);   

Route::get('/orders', [BookingController::class, 'bookingList'])->name('booking.list');
Route::get('/booking/{booking}/edit', [BookingController::class, 'bookingedit'])->name('booking.edit');
Route::POST('/booking/update/{id}', [BookingController::class, 'update'])->name('booking.update');
Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::post('/calculate-extension-price', [BookingController::class, 'calculateExtensionPrice']);

// Route::get("/reviews", function(){
//    return View::make("apps.reviews");
// });

Route::get('/calendar/{id?}', [AvailabilityController::class, 'calendarShow']);
Route::get('/calendardata/{id}', [AvailabilityController::class, 'calendar'])->name('calendar.data');
Route::get('transactions', [TransactionController::class, 'transaction']);
 

Route::middleware(['auth'])->group(function () {
    Route::get("/reviews", [ReviewController::class, 'index'])
        ->name('reviews.index');

    Route::prefix('listings/create')->name('listings.create.')->group(function () {
        Route::get('step-1',  [PropertyWizardController::class, 'createStep1'])->name('step1');
		Route::post('step-1', [PropertyWizardController::class, 'storeStep1'])->name('storeStep1');
      
        Route::get('step-2',  [PropertyWizardController::class, 'createStep2'])->name('step2');
         Route::post('step-2', [PropertyWizardController::class, 'storeStep2'])->name('storeStep2');

        Route::get('step-3',  [PropertyWizardController::class, 'createStep3'])->name('step3');
     	Route::post('step-3', [PropertyWizardController::class, 'storeStep3'])->name('storeStep3');

        Route::get('step-4', [PropertyWizardController::class, 'createStep4'])->name('step4');
 		Route::post('step-4', [PropertyWizardController::class, 'storeStep4'])->name('storeStep4');

        Route::get('step-5',  [PropertyWizardController::class, 'createStep5'])->name('step5');
		Route::post('step-5', [PropertyWizardController::class, 'storeStep5'])->name('storeStep5');

       Route::get('step-6',  [PropertyWizardController::class, 'createStep6'])->name('step6');
		Route::post('step-6', [PropertyWizardController::class, 'storeStep6'])->name('storeStep6');;
    });

	Route::prefix('listings/edit')->name('listings.edit.')->group(function () {
        Route::get('step-1/{property}',  [PropertyWizardController::class, 'editStep1'])->name('step1');
		Route::post('update-step-1/{property}', [PropertyWizardController::class, 'updateStep1'])->name('storeStep1');

		Route::get('step-2/{property}',  [PropertyWizardController::class, 'editStep2'])->name('step2');
		Route::post('update-step-2/{property}', [PropertyWizardController::class, 'updateStep2'])->name('storeStep2');

		Route::get('step-3/{property}',  [PropertyWizardController::class, 'editStep3'])->name('step3');
		Route::post('update-step-3/{property}', [PropertyWizardController::class, 'updateStep3'])->name('storeStep3');

		Route::get('step-4/{property}',  [PropertyWizardController::class, 'editStep4'])->name('step4');
	    Route::post('update-step-4/{property}', [PropertyWizardController::class, 'updateStep4'])->name('storeStep4');

		Route::get('step-5/{property}', [PropertyWizardController::class, 'editStep5'])->name('step5');
		Route::post('update-step-5/{property}', [PropertyWizardController::class, 'updateStep5'])->name('storeStep5');

		Route::get('step-6/{property}', [PropertyWizardController::class, 'editStep6'])->name('step6');
		Route::post('update-step-6/{property}', [PropertyWizardController::class, 'updateStep6'])->name('storeStep6');
	});
	Route::delete('/property-gallery/{id}', [PropertyWizardController::class, 'deleteGalleryImage'])->name('property.gallery.delete');


	
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
  
	//Route::get('/property/{id}/availability-calendar-view', [AvailabilityController::class, 'calendarView']);

	

});

Route::get('/change-language/{lang}', function ($lang) {
    session(['locale' => $lang]);
    cookie()->queue('locale', $lang, 60 * 24 * 365);
    app()->setLocale($lang);

    $prev = url()->previous() ?: url('/');
    $prev = preg_replace('/([?&])lang=[^&]+(&|$)/', '$1', $prev);
    $prev = rtrim($prev, '?&');
    $hasQuery = Str::contains($prev, '?');

    $separator = $hasQuery ? '&' : '?';

    return redirect()->to($prev . $separator . 'lang=' . $lang);
})->name('change.language');


Route::get('/detail-list/{property}', [LandingPageController::class, 'detaillist'])->name('detail-list');
Route::get('/filter-property', [PropertyController::class, 'filterProperty'])->name('filter-property');
Route::get('/filter-model-property', [PropertyController::class, 'filtermodelProperty'])->name('filter-model-property');
Route::post('/listings/upload-temp-image', [PropertyWizardController::class, 'uploadTempImage'])->name('listings.uploadTempImage');
Route::get('/assign-host/{id}', [UserController::class, 'assignHostRole']);	
Route::post('/listings/delete-temp-image', [PropertyWizardController::class, 'deleteTempImage'])->name('listings.deleteTempImage');

Route::post('/listings/delete-tab-image', [PropertyWizardController::class, 'deleteTabsImage'])->name('listings.deleteTabImage');
Route::post('/toggle-favorite', [FavoriteController::class, 'toggleFavorite'])->name('toggle.favorite');

Route::post('/update-price-settings/{property}', [PropertyWizardController::class, 'updatePriceSettings'])->name('property.updatePriceSettings');

Route::get('/download-invoice/{bookingId}', [CheckoutController::class, 'downloadInvoice'])
    ->name('download.invoice');
	
Route::get('/account/payments/manage', [MessagesController::class, 'abc'])
    ->name('account.payments.manage');

Route::get('/account.payments.gift-coupon', [MessagesController::class, 'xyg'])
    ->name('account.payments.gift-coupon.store');

// Route::get('/account.payments.payout.update', [MessagesController::class, 'payout'])
//     ->name('account.payments.payout.update');

Route::get('/account/payments/payout', [MessagesController::class, 'amountPayoutStatup'])
    ->name('account.payments.payout.setup');

Route::post('/customer/update-image', [CustomerProfileController::class, 'updateImage'])
    ->name('customer.updateImage');	


Route::get("/guest-travel", function(){
   return View::make("apps.guest-travel");
});
// Route::get("/guest-privacy", function(){
//    return View::make("apps.guest-privacy");
// });
// Route::get("/guest-language", function(){
//    return View::make("apps.guest-language");
// });


Route::post('/properties/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store');
Route::get('/home/transactions', [HomeController::class, 'transactionsHome'])
    ->name('home.transactions.home');
