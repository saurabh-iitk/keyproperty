<?php
//Clear Cache facade value:
Route::get('/clean/clear-cache', function() {
    $exitCode = Artisan::call('cache:clear');
    return '<h1>Cache facade value cleared</h1>';
});

//Reoptimized class loader:
Route::get('/clean/optimize', function() {
    $exitCode = Artisan::call('optimize');
    return '<h1>Reoptimized class loader</h1>';
});

//Route cache:
Route::get('/clean/route-cache', function() {
    $exitCode = Artisan::call('route:cache');
    return '<h1>Routes cached</h1>';
});

//Clear Route cache:
Route::get('/clean/route-clear', function() {
    $exitCode = Artisan::call('route:clear');
    return '<h1>Route cache cleared</h1>';
});

//Clear View cache:
Route::get('/clean/view-clear', function() {
    $exitCode = Artisan::call('view:clear');
    return '<h1>View cache cleared</h1>';
});

//Clear Config cache:
Route::get('/clean/config-cache', function() {
    $exitCode = Artisan::call('config:cache');
    return '<h1>Clear Config cleared</h1>';
});

Route::get('/', 'HomeController@home')->name('home');

Route::get('/find-near-by', 'HomeController@find_near_by')->name('find-near-by');
Route::post('/', 'HomeController@find_near_by_save')->name('find-near-by-save');
Route::get('/for-payment/{id}', 'HomeController@paymentByRazorpay')->name('for-payment');
Route::post('/', 'HomeController@paymentByRazorpayStore')->name('for-payment-store');


Route::get('/import_square', 'HomeController@import_square')->name('importSquare');

Route::get('/import_square_img', 'HomeController@import_square_img')->name('import_square_img');


Route::get('/{slug}', 'HomeController@home')->name('slug');
Route::get('/account/login', 'HomeController@login')->name('login');
Route::get('/account/register', 'HomeController@register')->name('register');
Route::post('/account/register-user', 'HomeController@register_user')->name('registerUser');

Route::post('/account/login-check', 'LoginController@logincheck')->name('logincheck');
Route::get('/sale/{slug}', 'BuyController@sale')->name('sale');
Route::get('/builder/{slug}', 'BuyController@builder')->name('builder');
Route::get('/builder/profile/{slug}', 'BuyController@builderProfile')->name('builderProfile');
Route::get('/rent/{slug}', 'RentController@rent')->name('rent');
Route::get('/project/{slug}', 'ProjectFrontController@project')->name('project');
Route::get('/sale/property-details/{slug}', 'BuyController@propertyDetails')->name('propertyDetails');
Route::get('/rent/property-details/{slug}', 'RentController@propertyDetails')->name('rentpropertyDetails');
Route::get('/page/{slug}', 'HomeController@page')->name('page');
Route::get('/project/project-details/{slug}', 'KeyProjectController@projectDetails')->name('projectDetails');
Route::post('/ajax/getCity', 'AjaxController@getCity')->name('getCity');
Route::post('/ajax/getUser', 'AjaxController@getUser')->name('getUser');
Route::post('/ajax/getFrontCity', 'AjaxController@getFrontCity')->name('getFrontCity');
Route::post('/search', 'SearchController@fetchData')->name('fetchData');
Route::get('/search/{city}/{type}/{id}', 'SearchController@fetchDatabyCategory')->name('fetchDatabyCategory');
Route::get('/user/plans/', 'HomeController@plans')->name('plans');
Route::get('user/razorpay', 'RazorpayController@razorpay')->name('razorpay');
Route::post('user/razorpaypayment', 'RazorpayController@store')->name('payment');
Route::get('api/postData', 'ExcelController@postData')->name('postData');
Route::post('/ajax/mbgetCity', 'AjaxController@mbgetCity')->name('mbgetCity');
Route::get('ajax',function() { return view('message');});


    
Route::group(['prefix'=>'account/portal','middleware' => 'checkrole'],function(){
    Route::get('/', 'UserController@dashboard')->name('dashboard');
    Route::get('/logout', 'UserController@logout')->name('user.logout');
    Route::resource('/user', 'UserController');
    Route::get('/general_setting', 'UserController@general_setting')->name('user.general');
    Route::get('/editProfile','UserController@editProfile')->name('user.editProfile');
    Route::get('/getpasswordPage','UserController@getpasswordPage')->name('user.getpasswordPage');
    Route::post('/changePassword','UserController@changePassword')->name('user.changePassword');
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
    Route::post('/getBlockUser','AjaxController@get_user_block')->name('user.getBlockUser');
    Route::post('/fetchCity', 'AjaxController@fetchCity')->name('fetchCity');
    Route::post('/upload_media', 'UploadMedia@store')->name('media.store');
    Route::post('/getMedia','UploadMedia@getMedia')->name('media.getMedia');
    Route::post('/getMediaCount','UploadMedia@getMediaCount')->name('media.getMediaCount');
    Route::post('/setMedia','UploadMedia@setMedia')->name('media.setMedia');
    Route::get('/fetch_media', 'UploadMedia@fetch_media')->name('media.paginate');
    Route::post('/getmultiplemedia', 'UploadMedia@getmultiplemedia')->name('media.getmultiplemedia');
    Route::post('/getSinglemedia', 'UploadMedia@getSinglemedia')->name('media.getSinglemedia');
    Route::post('/removeMedia', 'UploadMedia@removeMedia')->name('media.removeMedia');
    Route::resource('/property', 'PropertyController');
    Route::post('/prstatus', 'PropertyController@status')->name('property.status');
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

    Route::get('/user/delete/{id}', 'UserController@deleteUser')->name('user.delete');
        
    Route::get('/whatsapp-lead', 'WhatsappLeadController@whatsapp_lead')->name('whatsapp-lead.index');
    Route::post('/whatsapp-lead/status', 'WhatsappLeadController@status')->name('whatsapp-lead.status');
    
    Route::get('/all-whatsapp-lead', 'WhatsappLeadController@all_whatsapp_lead')->name('all-whatsapp-lead.index');
    Route::post('/all-whatsapp-lead/status', 'WhatsappLeadController@all_whatsapp_lead_status')->name('all-whatsapp-lead.status');
    Route::get('/insert-all-whatsapp-leads', 'WhatsappLeadController@insertData');
 });

    
