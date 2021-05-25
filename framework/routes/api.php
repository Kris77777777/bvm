<?php

use Illuminate\Http\Request;
Route::namespace ('Api')->middleware(['throttle'])->group(function () {
	Route::post('/login', 'Auth@login');
	Route::post('/user-registration', 'UsersApi@user_registration');
	Route::post('/user-login', 'UsersApi@user_login'); //without social media connected
	Route::post('/user-login-sm', 'UsersApi@login_with_sm'); //login through social media
	Route::post('/forgot-password', 'UsersApi@forgot_password');
	Route::post('/get-settings', 'DriversApi@get_settings');
	Route::get('/codes', 'DriversApi@get_code');

});

Route::namespace ('Api')->middleware(['throttle', 'auth:api'])->group(function () {
	Route::post('/edit-user-profile', 'UsersApi@edit_profile');
	Route::post('/change-password', 'UsersApi@change_password');
	Route::post('/message-us', 'UsersApi@message_us');
	Route::post('/book-now', 'UsersApi@book_now');
	Route::post('/book-later', 'UsersApi@book_later');
	Route::post('/update-destination', 'UsersApi@update_destination');
	Route::post('/review', 'UsersApi@review');
	Route::post('/ride-history', 'UsersApi@ride_history');
	Route::post('/user-single-ride', 'UsersApi@user_single_ride_info');
	Route::post('/get-reviews', 'UsersApi@get_reviews');
	Route::post('/user-logout', 'UsersApi@user_logout');
	Route::post('/change-availability', 'DriversApi@change_availability');
	Route::post('/ride-requests', 'DriversApi@ride_requests');
	Route::post('/single-ride-request', 'DriversApi@single_ride_request');
	Route::post('/accept-ride-request', 'DriversApi@accept_ride_request');
	Route::post('/cancel-ride-request', 'DriversApi@cancel_ride_request');
	Route::post('/reject-ride-request', 'DriversApi@reject_ride_request');
	Route::post('/driver-rides', 'DriversApi@driver_rides');
	Route::post('/single-ride-info', 'DriversApi@single_ride_info');
	Route::post('/start-ride', 'DriversApi@start_ride');
	Route::post('/destination-reached', 'DriversApi@destination_reached');
	Route::post('/confirm-payment', 'DriversApi@confirm_payment');
	Route::post('/active-drivers', 'DriversApi@active_drivers');

});

Route::middleware('auth:api')->post('/user', function (Request $request) {
	return $request->user();
});

Route::namespace ('Api')->group(function () {
    Route::post('/authorize', 'AuthController@getAuthorizeCode');

    Route::group(['prefix' => 'customer' ,'middleware' => 'i18n'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::post('login', 'CustomerAuthController@login');
            Route::post('logout', 'CustomerAuthController@logout');

            Route::group(['prefix' => 'forget'], function () {
                Route::post('/', 'CustomerAuthController@generateForgetCode');
                Route::post('/verify', 'CustomerAuthController@verifyForgetCode');
                Route::post('/reset', 'CustomerAuthController@resetPassword');
            });

            Route::group(['prefix' => 'profile', 'middleware' => 'customer.auth'], function () {
                Route::get('/', 'CustomerController@getProfile');
            });

            Route::post('/password', 'CustomerController@updatePassword')->middleware('customer.auth');
        });

        Route::group(['prefix' => 'product', 'middleware' => 'customer.auth'], function () {
           Route::get('/list', 'ProductController@listCustomer');
        });

        Route::group(['prefix' => 'feedback', 'middleware' => 'customer.auth'], function() {
            Route::post('/create', 'FeedbackController@createCustomer');
        });

        Route::group(['prefix' => 'issue', 'middleware' => 'customer.auth'], function() {
            Route::post('/create', 'IssueController@createCustomer');
        });

        Route::group(['prefix' => 'product', 'middleware' => 'customer.auth'], function () {
            Route::get('/list', 'ProductController@listCustomer');
        });

        Route::group(['prefix' => 'vehicle', 'middleware' => 'customer.auth'], function () {
            Route::get('/suggestion', 'VehicleController@listSuggestionCustomer');
            Route::get('/suggestion/show/{id}', 'VehicleController@showSuggestionCustomer');
        });

        Route::group(['prefix' => 'booking', 'middleware' => 'customer.auth'], function () {
            Route::get('/list', 'BookingController@listCustomer');
            Route::get('/list_history', 'BookingController@listHistoryCustomer');
            Route::get('/show/{id}', 'BookingController@showCustomer');
            Route::post('/cancel', 'BookingController@customerCancel');
            Route::post('/confirm', 'BookingController@confirmCustomer');
            Route::get('/generate_pdf','BookingController@generatePdfBooking');
            Route::get('/order/{id}/detail','BookingController@detailBookingOrderCustomer');

        });

        Route::group(['prefix' => 'location', 'middleware' => 'customer.auth'], function () {
            Route::get('/list', 'CustomerLocationController@listCustomer');
        });

        Route::group(['prefix' => 'discharge', 'middleware' => 'customer.auth'], function() {
            Route::get('/list','DischargeController@listDischargeCustomer');
            Route::post('/{id}/store','DischargeController@storeDischargeCustomer');
        });

        Route::group(['prefix' => 'notification', 'middleware' => 'customer.auth'], function (){
            Route::get('/list', 'NotificationController@listCustomer');
            Route::get('/read/{id}', 'NotificationController@readCustomer');
        });

        Route::group(['prefix' => 'order', 'middleware' => 'customer.auth'], function() {
            Route::post('/complete/{id}', 'OrderController@completeCustomer');
            Route::post('/check_discharge/{id}', 'OrderController@checkDischargeCustomer');
        });
    });

    Route::group(['prefix' => 'driver' , 'middleware' => 'i18n'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::post('login', 'DriverAuthController@login');
            Route::post('logout', 'DriverAuthController@logout')->middleware('driver.auth');

            Route::group(['prefix' => 'forget'], function () {
                Route::post('/', 'DriverAuthController@generateForgetCode');
                Route::post('/verify', 'DriverAuthController@verifyForgetCode');
                Route::post('/reset', 'DriverAuthController@resetPassword');
            });

            Route::group(['prefix' => 'profile', 'middleware' => 'driver.auth'], function () {
                Route::get('', 'DriverController@getProfile');
                Route::post('', 'DriverController@updateProfile');
                Route::post('/location', 'DriverController@updateLocation');
            });
        });

        Route::group(['prefix' => 'feedback', 'middleware' => 'driver.auth'], function() {
            Route::post('/create', 'FeedbackController@createDriver');
        });

        Route::group(['prefix' => 'issue', 'middleware' => 'driver.auth'], function() {
            Route::get('/list_available', 'IssueController@listDriver');
            Route::post('/create', 'IssueController@createDriver');
        });

        Route::group(['prefix' => 'delivery', 'middleware' => 'driver.auth'], function() {
            Route::get('/list', 'DeliveryController@list');
            Route::get('/show/{id}', 'DeliveryController@show');
            Route::get('/{id}/station/{station_id}', 'DeliveryController@showDeliveryStation');
            Route::post('/start/{id}', 'DeliveryController@startDelivery');
            Route::post('/return/{id}', 'DeliveryController@returnBack');
            Route::post('/arrive_parking/{id}', 'DeliveryController@arrivedInParking');

            Route::group(['prefix' => '{id}'], function() {
                Route::post('/arrive/{station_id}', 'OrderController@confirmArrive');
                Route::post('/drop_off/{station_id}', 'OrderController@confirmDropOff');
                Route::post('/complete/{station_id}', 'OrderController@confirmComplete');
            });
        }); 

        // Route::group(['prefix' => 'order', 'middleware' => 'driver.auth'], function() {
        //     Route::post('/arrive/{id}', 'OrderController@arriveDriver');
        //     Route::post('/discharge/{id}', 'OrderController@dischargeDriver');
        // });

        Route::group(['prefix' => 'notification', 'middleware' => 'driver.auth'], function (){
            Route::get('/list', 'NotificationController@listDriver');
            Route::get('/read/{id}', 'NotificationController@readDriver');
        });

        Route::group(['prefix' => 'trip_issue', 'middleware' => 'driver.auth'], function() {
            Route::get('/list_available', 'TripIssueController@listDriver');
            Route::post('/create', 'TripIssueController@createDriver');
        });
    });
});
