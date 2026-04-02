
<?php
    //Clear Cache facade value:
    Route::get('/clean/clear-cache', function () {
        $exitCode = Artisan::call('cache:clear');
        return '<h1>Cache facade value cleared</h1>';
    });

    //Reoptimized class loader:
    Route::get('/clean/optimize', function () {
        $exitCode = Artisan::call('optimize');
        return '<h1>Reoptimized class loader</h1>';
    });

    //Route cache:
    Route::get('/clean/route-cache', function () {
        $exitCode = Artisan::call('route:cache');
        return '<h1>Routes cached</h1>';
    });

    //Clear Route cache:
    Route::get('/clean/route-clear', function () {
        $exitCode = Artisan::call('route:clear');
        return '<h1>Route cache cleared</h1>';
    });

    //Clear View cache:
    Route::get('/clean/view-clear', function () {
        $exitCode = Artisan::call('view:clear');
        return '<h1>View cache cleared</h1>';
    });

    //Clear Config cache:
    Route::get('/clean/config-cache', function () {
        $exitCode = Artisan::call('config:cache');
        return '<h1>Clear Config cleared</h1>';
    });

    Route::get('/', 'HomeController@home')->name('home');

    Route::get('/find-near-by', 'HomeController@find_near_by')->name('find-near-by');
    Route::post('/find-near-by-store', 'HomeController@find_near_by_save')->name('find-near-by-save');
    Route::post('/find-near-by/payment', 'HomeController@raz_customer_payment')->name('raz_customer_payment');
    Route::post('/find-near-by/raz_customer_payment_success', 'HomeController@raz_customer_payment_success')->name('raz_customer_payment_success');
    Route::post('/find-near-by/payment_fail_rz', 'HomeController@payment_fail_rz')->name('payment_fail_rz');

    Route::get('/import_square', 'HomeController@import_square')->name('importSquare');
    Route::get('/delete_duplicate', 'HomeController@delete_duplicate')->name('delete_duplicate');
    Route::get('/import_square_img', 'HomeController@import_square_img')->name('import_square_img');

    //sitemap generation
    Route::get('/generate_property_sitemap', 'SitemapController@generatePropertySitemap');
    Route::get('/generate_page_sitemap', 'SitemapController@generatePageSitemap');
    Route::get('/generate_user_sitemap', 'SitemapController@generateUserSitemap');
    Route::get('/generate_bookmark_sitemap', 'SitemapController@generateBookMarkSitemap');
    
    Route::group(['middleware' => 'guest'], function () {
        Route::get('/account/login', 'HomeController@login')->name('login');
        Route::get('/account/register', 'HomeController@register')->name('register');
        Route::post('/account/register-user', 'HomeController@register_user')->name('registerUser');
        Route::get('/account/forgot-password', 'HomeController@forgot_password')->name('forgot_password');
        Route::post('/account/forgot-password', 'HomeController@forgot_password_submit')->name('forgot_password_submit');
        Route::get('/account/reset-password', 'HomeController@reset_password')->name('reset_password');
        Route::post('/account/reset-password', 'HomeController@reset_password_submit')->name('reset_password_submit');
    });
    
    Route::post('/account/sendResetOtp', 'HomeController@sendResetOtp')->name('sendResetOtp');
    Route::post('/account/verifyResetOtp', 'HomeController@verifyResetOtp')->name('verifyResetOtp');

   

    Route::post('/account/login-check', 'LoginController@logincheck')->name('logincheck');
    Route::get('/sale/{slug}', 'BuyController@sale')->name('sale');

    Route::get('/builder/{slug}', 'BuyController@builder')->name('builder');
    Route::get('/broker/{slug}', 'BuyController@broker')->name('broker');


    Route::get('/profile/{slug}', 'BuyController@public_profile')->name('public_profile');
    Route::get('/rent/{slug}', 'RentController@rent')->name('rent');
    Route::get('/project/{slug}', 'ProjectFrontController@project')->name('project');
    Route::get('/sale/property-details/{slug}', 'BuyController@propertyDetails')->name('propertyDetails');
    Route::get('/rent/property-details/{slug}', 'RentController@propertyDetails')->name('rentpropertyDetails');
    Route::get('/page/{slug}', 'HomeController@page')->name('page');
    Route::get('/project/project-details/{slug}', 'KeyProjectController@projectDetails')->name('projectDetails');
    Route::post('/ajax/getCity', 'AjaxController@getCity')->name('getCity');
    Route::post('/ajax/getLocalityFromCity', 'AjaxController@getLocalityFromCity')->name('getLocalityFromCity');
    Route::post('/ajax/getCategoryFromType', 'AjaxController@getCategoryFromType')->name('getCategoryFromType');
    Route::post('/ajax/getHomeLocation', 'AjaxController@getHomeLocation')->name('getHomeLocation');
    Route::post('/ajax/getFilterLocation', 'AjaxController@getFilterLocation')->name('getFilterLocation');
    Route::post('/ajax/getProjectFromCity', 'AjaxController@getProjectFromCity')->name('getProjectFromCity');
    Route::post('/ajax/getPropertyData', 'AjaxController@getPropertyData')->name('getPropertyData');
    Route::post('/ajax/getUser', 'AjaxController@getUser')->name('getUser');
    Route::post('/ajax/getFrontCity', 'AjaxController@getFrontCity')->name('getFrontCity');
    Route::post('/ajax/getFrontCityData', 'AjaxController@getFrontCityData')->name('getFrontCityData');
    Route::post('/ajax/saveLead', 'BuyController@saveLead')->name('saveLead');
    Route::post('/ajax/verifyOtp', 'BuyController@verifyOtp')->name('verifyOtp');
    Route::post('/ajax/resendOtp', 'BuyController@resendOtp')->name('resendOtp');
    Route::post('/ajax/markFavourite', 'AjaxController@markFavourite')->name('markFavourite');
    Route::post('/ajax/sendLoginOtp', 'AjaxController@sendLoginOtp')->name('sendLoginOtp');
    Route::post('/ajax/verifyLoginOtp', 'AjaxController@verifyLoginOtp')->name('verifyLoginOtp');
    Route::post('/ajax/resendLoginOtp', 'AjaxController@resendLoginOtp')->name('resendLoginOtp');
    Route::post('/ajax/sendRegisterOtp', 'AjaxController@sendRegisterOtp')->name('sendRegisterOtp');
    Route::post('/ajax/verifyRegisterOtp', 'AjaxController@verifyRegisterOtp')->name('verifyRegisterOtp');
    Route::post('/ajax/resendRegisterOtp', 'AjaxController@resendRegisterOtp')->name('resendRegisterOtp');
    Route::get('/search', 'SearchController@fetchData')->name('fetchData');
    Route::get('/search/{city}/{type}/{id}', 'SearchController@fetchDatabyCategory')->name('fetchDatabyCategory');

    Route::group(['middleware' => 'checkrole'], function () {
        Route::get('user/razorpay', 'RazorpayController@razorpay')->name('razorpay');
        Route::post('user/razorpaypayment', 'RazorpayController@store')->name('payment');
    });

    Route::get('/user/plans/', 'HomeController@plans')->name('plans');
    Route::get('api/postData', 'ExcelController@postData')->name('postData');
    Route::post('/ajax/mbgetCity', 'AjaxController@mbgetCity')->name('mbgetCity');
    Route::get('ajax', function () {return view('message');});

    Route::group(['prefix' => 'account/portal', 'middleware' => 'checkrole'], function () {
        Route::get('/', 'UserController@dashboard')->name('dashboard');
        Route::get('/logout', 'UserController@logout')->name('user.logout');
        Route::get('/user/index', 'UserController@index')->name('user.index');
        Route::get('/user/create', 'UserController@create')->name('user.create');
        Route::post('/user/create', 'UserController@store')->name('user.store');
        Route::get('/user/edit/{id}', 'UserController@profile')->name('user.edit');
        Route::delete('/user/{id}', 'UserController@destroy')->name('user.destroy');
        Route::put('/user/{id}', 'UserController@update')->name('user.update');
        Route::get('/general_setting', 'UserController@general_setting')->name('user.general');
        Route::get('/editProfile', 'UserController@editProfile')->name('user.editProfile');
        Route::get('/favourite_properties', 'UserController@favourite_properties')->name('favourite_properties');
        Route::get('/delete_favourite', 'UserController@delete_favourite')->name('delete_favourite');
        Route::get('/getpasswordPage', 'UserController@getpasswordPage')->name('user.getpasswordPage');
        Route::post('/demo_data', 'UserController@demo_data')->name('user.demo_data');
        Route::post('/changePassword', 'UserController@changePassword')->name('user.changePassword');
        Route::resource('/city', 'CityController');
        Route::post('/cstatus', 'CityController@status')->name('city.status');
        Route::post('/callow', 'CityController@allowed')->name('city.callow');
        Route::resource('/amenities', 'AmenitiesController');
        Route::post('/astatus', 'AmenitiesController@status')->name('amenities.status');
        Route::resource('/furnishing', 'FurnishingController');
        Route::post('/fstatus', 'FurnishingController@status')->name('furnishing.status');
        Route::resource('/category', 'CategoryController');
        Route::post('/catstatus', 'CategoryController@status')->name('category.status');
        Route::resource('/bhk', 'BHKController');
        Route::post('/bstatus', 'BHKController@status')->name('bhk.status');
        Route::resource('/role', 'RoleController');
        Route::post('/rstatus', 'RoleController@status')->name('role.status');
        Route::resource('/permission', 'PermissionController');
        Route::post('/getBlockUser', 'AjaxController@get_user_block')->name('user.getBlockUser');
        Route::post('/fetchCity', 'AjaxController@fetchCity')->name('fetchCity');
        Route::post('/fetchCityData', 'AjaxController@fetchCityData')->name('fetchCityData');
        Route::post('/upload_media', 'UploadMedia@store')->name('media.store');
        Route::post('/getMedia', 'UploadMedia@getMedia')->name('media.getMedia');
        Route::post('/getMediaCount', 'UploadMedia@getMediaCount')->name('media.getMediaCount');
        Route::post('/setMedia', 'UploadMedia@setMedia')->name('media.setMedia');
        Route::get('/fetch_media', 'UploadMedia@fetch_media')->name('media.paginate');
        Route::post('/getmultiplemedia', 'UploadMedia@getmultiplemedia')->name('media.getmultiplemedia');
        Route::post('/getSinglemedia', 'UploadMedia@getSinglemedia')->name('media.getSinglemedia');
        Route::post('/removeMedia', 'UploadMedia@removeMedia')->name('media.removeMedia');
        Route::resource('/property', 'PropertyController');
        Route::get('/properties', 'PropertyController@getProperties')->name('getProperties');
        Route::post('/prstatus', 'PropertyController@status')->name('property.status');
        Route::post('/property_featured', 'PropertyController@featured')->name('property.featured');
        Route::resource('/project', 'ProjectController');
        Route::post('/projstatus', 'ProjectController@status')->name('project.status');
        Route::resource('/package', 'PackageController');
        Route::post('/pkgstatus', 'PackageController@status')->name('package.status');
        Route::resource('/page', 'PageController');
        Route::resource('/plan', 'PlanController');
        Route::post('/editAboutus', 'PageController@editAboutus')->name('editAboutus');
        Route::post('/import', 'ExcelController@import')->name('import');
        Route::get('/export', 'ExcelController@export')->name('export');
        Route::get('/propertyData', 'ExcelController@propertyData')->name('propertyData');
        Route::get('/userData', 'ExcelController@userData')->name('userData');
        Route::post('/importUsers', 'ExcelController@importUsers')->name('importUsers');
        Route::get('/whatsapp-lead', 'WhatsappLeadController@whatsapp_lead')->name('whatsapp-lead.index');
        Route::post('/whatsapp-lead/status', 'WhatsappLeadController@status')->name('whatsapp-lead.status');
        Route::get('/all-whatsapp-lead', 'WhatsappLeadController@all_whatsapp_lead')->name('all-whatsapp-lead.index');
        Route::post('/all-whatsapp-lead/status', 'WhatsappLeadController@all_whatsapp_lead_status')->name('all-whatsapp-lead.status');
        Route::get('/insert-all-whatsapp-leads', 'WhatsappLeadController@insertData');
        Route::get('/reports/property_lead_report', 'ReportController@property_lead_report')->name('property_lead_report');
        Route::get('/payment-status', 'RazorpayPaymentController@index')->name('payment.index');
        Route::get('/find-nearby-status', 'FindNearbyController@index')->name('findNearby.index');
        Route::get('/find-nearby-leads-status', 'BrokerController@index')->name('findNearby_leads.index');
        Route::get('/find-brokers-nearby', 'IndividualController@index')->name('broker_leads.index');
        Route::resource('/promo-codes', 'PromoCodeController');
        Route::post('/apply-promo-code', 'AjaxController@applyPromoCode')->name('apply-promo-code');
        Route::get('/user-plans', 'UserPlanController@index')->name('user-plan.index');
        Route::get('/user-plans/create', 'UserPlanController@create')->name('user-plan.create');
        Route::post('/user-plans/store', 'UserPlanController@store')->name('user-plan.store');

        Route::get('/bookmark/index', 'BookmarkController@index')->name('bookmark-link.index');
        Route::get('/bookmark/add', 'BookmarkController@create')->name('bookmark-link.create');
        Route::post('/bookmark/add', 'BookmarkController@store')->name('bookmark-link.store');
        Route::get('/bookmark/edit/{id}', 'BookmarkController@edit')->name('bookmark-link.edit');
        Route::put('/bookmark/edit/{id}', 'BookmarkController@update')->name('bookmark-link.update');
        Route::delete('/bookmark/destroy/{id}', 'BookmarkController@destroy')->name('bookmark-link.destroy');

    });
Route::get('/{slug}', 'HomeController@home')->name('slug');