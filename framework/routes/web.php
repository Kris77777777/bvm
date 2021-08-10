<?php

use App\Model\VehicleTypeModel;

Route::get('fare', function () {

    $no_seats = VehicleTypeModel::pluck('seats')->toArray();
    dd(max($no_seats));

    $input = array("Neo", "Morpheus", "Trinity", "Cypher", "Tank");
    $rand_keys = array_rand($input);
    dd($rand_keys);
});

use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

Route::get('notify-test', function () {
    // sample notification testing
    $auth = array(
        'VAPID' => array(
            'subject' => 'Alert about new post',
            'publicKey' => 'BKt+swntut+5W32Psaggm4PVQanqOxsD5PRRt93p+/0c+7AzbWl87hFF184AXo/KlZMazD5eNb1oQVNbK1ti46Y=',
            'privateKey' => 'NaMmQJIvddPfwT1rkIMTlgydF+smNzNXIouzRMzc29c=', // in the real world, this would be in a secret file
        ),
    );

    $select1 = DB::table('push_notification')->select('*')->get()->toArray();
    $webPush = new WebPush($auth);
    foreach ($select1 as $fetch) {
        $sub = Subscription::create([
            'endpoint' => $fetch->endpoint, // Firefox 43+,
            'publicKey' => $fetch->publickey, // base 64 encoded, should be 88 chars
            'authToken' => $fetch->authtoken, // base 64 encoded, should be 24 chars
            'contentEncoding' => $fetch->contentencoding,
        ]);

        $array = array(
            'title' => "test",
            'body' => "test",
            'img' => url('files/' . Hyvikk::get('icon_img')),
            'url' => url('/'),
        );
        $object = json_encode($array);

        $webPush->sendNotification($sub, $object);

        foreach ($webPush->flush() as $report) {

            $endpoint = $report->getRequest()->getUri()->__toString();

        }

    }

});

Route::get('installation', 'LaravelWebInstaller@index');
Route::post('installed', 'LaravelWebInstaller@install');
Route::get('installed', 'LaravelWebInstaller@index');
Route::get('migrate', 'LaravelWebInstaller@db_migration');
Route::get('migration', 'LaravelWebInstaller@migration');
Route::get('upgrade', 'UpdateVersion@upgrade')->middleware('canInstall');
Route::get('upgrade3', 'UpdateVersion@upgrade3')->middleware('canInstall');

Auth::routes();

Route::get("/clear_cache", function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
});

Route::get("/", 'HomeController@index')->middleware(['lang_check', 'auth'])->name('/');
Route::get("/operation_dashboard", 'HomeController@operation_dashboard')->middleware(['lang_check', 'auth'])->name('operation_dashboard');
Route::get('/verify/{email}', 'ForgotPasswordController@verify');
Route::post('/verify', 'ForgotPasswordController@submitVerify')->name('verify');

Route::get('/reset/{email}/{token}', 'ForgotPasswordController@reset');
Route::post('/reset', 'ForgotPasswordController@submitResetPassword')->name('reset');

Route::group(['middleware' => ['lang_check', 'auth', 'officeadmin']], function () {
    Route::prefix('report')->group(function () {
        //Delivery
        Route::get('/delivery', 'ReportController@getDeliveryReport');
        //Customer contract
        Route::get('/contract', 'ReportController@getCustomerContractReport');
        //Customer
        Route::get('/customer', 'ReportController@getCustomerReport');
        //Driver
        Route::get('/driver', 'ReportController@getDriverReport');
        //Vehicle
        Route::get('/vehicle', 'ReportController@getVehicleReport');
        //Product Adjustment
        Route::get('/product_adjustment', 'ReportController@getProductAdjustmentReport');
        //Maintenance
        Route::get('/maintenance', 'ReportController@getMaintenanceReport');

        Route::prefix('income')->group(function () {
            Route::get('/', 'ReportsController@income');
            Route::post('/', 'ReportsController@income_post');
        });

        Route::prefix('expense')->group(function () {
            Route::get('/', 'ReportsController@expense');
            Route::post('/', 'ReportsController@expense_post');
        });

        Route::prefix('vendors')->group(function () {
            Route::get("/", "ReportsController@vendors")->name("reports.vendors");
            Route::post("/", "ReportsController@vendors_post")->name("reports.vendors");
        });

        Route::prefix('drivers')->group(function () {
            Route::get("/", "ReportsController@drivers")->name("reports.drivers");
            Route::post("/", "ReportsController@drivers_post")->name("reports.drivers");
        });

        Route::prefix('customers')->group(function () {
            Route::get("/", "ReportsController@customers")->name("reports.customers");
            Route::post("/", "ReportsController@customers_post")->name("reports.customers");
        });

        Route::prefix('users')->group(function () {
            Route::get("/", "ReportsController@users")->name("reports.users");
            Route::post("/", "ReportsController@users_post")->name("reports.users");
        });

        Route::prefix('yearly')->group(function () {
            Route::get("/", "ReportsController@yearly")->name("reports.yearly");
            Route::post("/", "ReportsController@yearly_post")->name("reports.yearly");
        });

        Route::post("booking", "ReportsController@booking_post")->name("reports.booking");
        Route::post("fuel", "ReportsController@fuel_post")->name("reports.fuel");
        Route::get("fuel", "ReportsController@fuel")->name("reports.fuel");
        // Route::get("parts", "ReportsController@parts")->name("reports.parts");
        Route::get("booking", "ReportsController@booking")->name("reports.booking");
        Route::get("delinquent", "ReportsController@delinquent")->name("reports.delinquent");

        Route::post('print-income', 'ReportsController@income_print');
        Route::post('print-expense', 'ReportsController@expense_print');
        Route::post('print-users-report', 'ReportsController@print_users');
        Route::post('print-customer-report', 'ReportsController@print_customer');
        Route::get('print-vendor-report', 'ReportsController@print_vendor');
        Route::post('print-driver-report', 'ReportsController@print_driver');
        Route::post('print-yearly-report', 'ReportsController@print_yearly');
        Route::post('print-fuel-report', 'ReportsController@print_fuel');
        Route::post('print-booking-report', 'ReportsController@print_booking');
        Route::post('print-deliquent-report', 'ReportsController@print_deliquent');
        Route::post('print-monthly-report', 'ReportsController@print_monthly');
        Route::get("monthly", "ReportsController@monthly")->name("reports.monthly");
        Route::post("monthly", "ReportsController@monthly_post")->name("reports.monthly");
        // Route::post("parts", "ReportsController@parts_post")->name("reports.parts");
        Route::post("delinquent", "ReportsController@delinquent_post")->name("reports.delinquent");
    });

    Route::group(['prefix' => 'vehicles'], function () { 
        Route::get('/', 'VehiclesController@index')->middleware('permission:vehicle-read')->name('vehicles.index');
        Route::post('/store', 'VehiclesController@store')->middleware('permission:vehicle-create')->name('vehicles.store');
        Route::get('/create', 'VehiclesController@create')->middleware('permission:vehicle-create')->name('vehicles.create');
        Route::patch('/{id}', 'VehiclesController@update')->middleware('permission:vehicle-update')->name('vehicles.update');
        Route::delete('/{id}', 'VehiclesController@destroy')->middleware('permission:vehicle-delete')->name('vehicles.destroy');
        Route::get('/{id}/edit', 'VehiclesController@edit')->middleware('permission:vehicle-update')->name('vehicles.edit');
        Route::post('/{id}/approve', 'VehiclesController@approve')->middleware('permission:vehicle-update');
        Route::post('/{id}/travel_status', 'VehiclesController@arriveInParking');
        Route::get('/{id}/compartment/create', 'VehiclesController@createCompartment')->middleware('permission:compartment-create');
        Route::get('/{id}/compartment/{compartment_id}/edit', 'VehiclesController@editCompartment')->middleware('permission:compartment-update');
        Route::post('/{id}/compartment/store', 'VehiclesController@storeCompartment')->middleware('permission:compartment-create');
        Route::post('/{id}/compartment/{compartment_id}/update', 'VehiclesController@updateCompartment')->middleware('permission:compartment-update');
        Route::post('/{id}/compartment/{compartment_id}/approve', 'VehiclesController@approveCompartment')->middleware('permission:compartment-approve');
        Route::delete('/{id}/compartment/{compartment_id}/delete', 'VehiclesController@destroyCompartment')->middleware('permission:compartment-delete');
    });

    //vehicle inspection
    Route::group(['prefix' => 'vehicle-inspection'], function () {
        Route::get('/', 'VehicleInspectionController@index')->middleware('permission:vehicle-inspection-read');
        Route::get('/create', 'VehicleInspectionController@create')->middleware('permission:vehicle-inspection-create');
        Route::post('/store', 'VehicleInspectionController@store')->middleware('permission:vehicle-inspection-create');
        Route::get('/{id}/edit', 'VehicleInspectionController@show')->middleware('permission:vehicle-inspection-read');
        Route::patch('/{id}', 'VehicleInspectionController@update')->middleware('permission:vehicle-inspection-update');
        Route::delete('/{id}', 'VehicleInspectionController@destroy')->middleware('permission:vehicle-inspection-delete');
        Route::post('/checked/{id}', 'VehicleInspectionController@checked')->middleware('permission:vehicle-inspection-checked');
        Route::post('/{id}/approve', 'VehicleInspectionController@approve')->middleware('permission:vehicle-inspection-approve');
    });

    //inspection question
    Route::group(['prefix' => 'inspection-question'], function () {
        Route::get('/', 'InspectionQuestionController@index')->middleware('permission:inspection-question-read');
        Route::get('/create', 'InspectionQuestionController@create')->middleware('permission:inspection-question-create');
        Route::post('/store', 'InspectionQuestionController@store')->middleware('permission:inspection-question-create');
        Route::get('/{id}/edit', 'InspectionQuestionController@show')->middleware('permission:inspection-question-update');
        Route::post('/{id}', 'InspectionQuestionController@update')->middleware('permission:inspection-question-update');
        Route::delete('/{id}', 'InspectionQuestionController@destroy')->middleware('permission:inspection-question-delete');
        Route::post('/{id}/approve', 'InspectionQuestionController@approve')->middleware('permission:inspection-question-update');
    });

    //inspection question group
    Route::group(['prefix' => 'inspection-question-group'], function () {
        Route::get('/', 'InspectionQuestionGroupController@index')->middleware('permission:inspection-question-group-read');
        Route::get('/create', 'InspectionQuestionGroupController@create')->middleware('permission:inspection-question-group-create');
        Route::post('/store', 'InspectionQuestionGroupController@store')->middleware('permission:inspection-question-group-create');
        Route::get('/{id}/edit', 'InspectionQuestionGroupController@show')->middleware('permission:inspection-question-group-update');
        Route::post('/{id}', 'InspectionQuestionGroupController@update')->middleware('permission:inspection-question-group-update');
        Route::delete('/{id}', 'InspectionQuestionGroupController@destroy')->middleware('permission:inspection-question-group-delete');
        Route::post('/{id}/approve', 'InspectionQuestionGroupController@approve')->middleware('permission:inspection-question-group-update');
    });

    Route::prefix('customers')->group(function () {
        Route::get('/{id}/location','CustomerLocationController@create');

        Route::prefix('location')->group(function () {
            Route::get('/{id}/edit', 'CustomerLocationController@edit');
            Route::post('/{id}/update', 'CustomerLocationController@update');
            Route::post('/{id}/delete', 'CustomerLocationController@destroy');
            Route::post('/add', 'CustomerLocationController@store');
            Route::get('/list_by_customer', 'CustomerLocationController@listLocationByCustomer');
            Route::get('/list_province','CustomerLocationController@listProvince');
            Route::get('/list_station','CustomerLocationController@listStation');            
        }); 

        Route::get('/{id}/sub-customer','SubCustomerController@create');
        Route::prefix('sub-customer')->group(function () {
            Route::get('/{id}/edit', 'SubCustomerController@edit');
            Route::post('/{id}/update', 'SubCustomerController@update');
            Route::post('/{id}/delete', 'SubCustomerController@destroy');
            Route::post('/store', 'SubCustomerController@store');
        });

        Route::get('/listAll', 'CustomersController@listAll');
    });

    Route::prefix('direction')->group(function () {
        Route::get('/', 'DirectionController@index')->middleware('permission:direction-read');
        Route::get('/create', 'DirectionController@create')->middleware('permission:direction-create');
        Route::post('/store', 'DirectionController@store')->middleware('permission:direction-create');
        Route::get('/{id}/edit', 'DirectionController@edit')->middleware('permission:direction-update');
        Route::post('/update', 'DirectionController@update')->middleware('permission:direction-update');
        Route::delete('/{id}', 'DirectionController@destroy')->middleware('permission:direction-delete');
        Route::post('/{id}/approve', 'DirectionController@approve')->middleware('permission:direction-approve');
    });

    Route::prefix('product')->group(function () {
        Route::get('/', 'ProductController@index')->middleware('permission:product-read')->name('product.index');
        Route::get('/create', 'ProductController@create')->middleware('permission:product-create')->name('product.create');
        Route::post('/store', 'ProductController@store')->middleware('permission:product-create')->name('product.create');
        Route::get('/{id}/edit', 'ProductController@edit')->middleware('permission:product-update')->name('product.update');
        Route::post('/update', 'ProductController@update')->middleware('permission:product-update')->name('product.update');
        Route::delete('/{id}', 'ProductController@destroy')->middleware('permission:product-delete')->name('product.delete');
        Route::get('/list', 'ProductController@list');
        Route::post('/{id}/approve', 'ProductController@approve')->middleware('permission:product-approve');

        Route::prefix('balance')->group(function () {
            Route::post('/store', 'ProductBalanceController@store')->middleware('permission:product-inventory-create');
            Route::post('/status/{id}', 'ProductBalanceController@updateStatus')->middleware('permission:product-inventory-read');
            Route::delete('/{id}', 'ProductBalanceController@destroy')->middleware('permission:product-inventory-delete');
            Route::post('/reserve/{id}', 'ProductBalanceController@updateReserve')->middleware('permission:product-inventory-reserve');
            Route::post('/reserve/{id}/approve', 'ProductBalanceController@approveReserve')->middleware('permission:product-reserve-approve');
            Route::post('/reserve/{id}/delete', 'ProductBalanceController@deleteReserve')->middleware('permission:product-reserve-delete');
        });
    });

    Route::get('chart','ChartController@index');

    Route::prefix('tank')->group(function () {
        Route::get('/', 'TankController@index')->middleware('permission:tank-read');
        Route::get('/create', 'TankController@create')->middleware('permission:tank-create');
        Route::post('/store', 'TankController@store')->middleware('permission:tank-create');
        Route::get('/{id}/edit', 'TankController@edit')->middleware('permission:tank-update');
        Route::post('/update', 'TankController@update')->middleware('permission:tank-update');
        Route::delete('/{id}', 'TankController@destroy')->middleware('permission:tank-delete');
    });

    //role
    Route::group(['prefix' => 'roles'], function () {
        Route::get('/', 'RoleController@index')->middleware('permission:role-read');
        Route::get('/create', 'RoleController@create')->middleware('permission:role-create');
        Route::post('/', 'RoleController@store')->middleware('permission:role-create');
        Route::get('/{id}/edit', 'RoleController@show')->middleware('permission:role-update');
        Route::put('/{id}', 'RoleController@update')->middleware('permission:role-update');
        Route::delete('/{id}', 'RoleController@destroy')->middleware('permission:role-delete');
        Route::post('/{id}/status', 'RoleController@updateStatus');
        Route::post('/{id}/approve', 'RoleController@approve')->middleware('permission:role-approve');
    });

    Route::prefix('trip_issue')->group(function () {
        Route::get('/', 'TripIssueController@index')->middleware('permission:trip-issue-read');
        Route::get('/create', 'TripIssueController@create')->middleware('permission:trip-issue-create');
        Route::post('/store', 'TripIssueController@store')->middleware('permission:trip-issue-create');
        Route::get('/{id}/edit', 'TripIssueController@edit')->middleware('permission:trip-issue-update');
        Route::post('/update', 'TripIssueController@update')->middleware('permission:trip-issue-update');;
        Route::delete('/{id}', 'TripIssueController@destroy')->middleware('permission:trip-issue-delete');;
        Route::post('/{id}/approve', 'TripIssueController@approve')->middleware('permission:trip-issue-approve');
    });

    Route::prefix('station')->group(function () {
        Route::get('/', 'StationController@index')->middleware('permission:station-read');
        Route::get('/create', 'StationController@create')->middleware('permission:station-create');
        Route::post('/store', 'StationController@store')->middleware('permission:station-create');
        Route::get('/{id}/edit', 'StationController@edit')->middleware('permission:station-update');
        Route::post('/update', 'StationController@update')->middleware('permission:station-update');
        Route::delete('/{id}', 'StationController@destroy')->middleware('permission:station-delete');
        Route::post('/{id}/approve', 'StationController@approve')->middleware('permission:station-approve');
    });

    Route::prefix('booking')->group(function () {
        Route::get('/', 'BookingController@index')->middleware('permission:booking-read');
        Route::get('/{id}/edit', 'BookingController@edit')->middleware('permission:booking-update');
        Route::post('{id}/update', 'BookingController@update')->middleware('permission:booking-update');
        Route::get('/create', 'BookingController@create')->middleware('permission:booking-create');
        Route::post('/store', 'BookingController@store')->middleware('permission:booking-create');
        Route::delete('/{id}', 'BookingController@destroy')->middleware('permission:booking-delete');
        Route::post('/{id}/cancel', 'BookingController@cancelBooking')->middleware('permission:booking-cancel');
        Route::post('/{id}/approve', 'BookingController@approveBooking')->middleware('permission:booking-approve');
        Route::post('/{id}/confirm', 'BookingController@confirmBooking')->middleware('permission:booking-confirm');
        Route::get('/{id}/quickbooking', 'BookingController@quickBooking')->middleware('permission:booking-create');
        Route::get('/{id}/detail', 'BookingController@detail')->middleware('permission:booking-read');
        Route::get('/print_booking', 'BookingController@printBooking');
        Route::get('/print_booking/{id}','BookingController@print');

        Route::prefix('truck')->group(function () {
            Route::get('/list_suggestion', 'BookingController@listSuggestionDriver');
            Route::get('/list_suggestion_by_booking', 'BookingController@listSuggestionDriverByBooking');
        });
    });

    Route::prefix('bookings')->group(function () {
        Route::get('/receipt/{id}', 'BookingsController@receipt');
        Route::get('/payment/{id}', 'BookingsController@payment');

        Route::prefix('complete')->group(function () {
            Route::post('/', 'BookingsController@complete_post')->name("bookings.complete");
            Route::get('/', 'BookingsController@complete_post')->name("bookings.complete");
            Route::get('/{id}', 'BookingsController@complete');
        });
    });

    Route::prefix('drivers')->group(function () {
        Route::get("/enable/{id}", 'DriverController@enable');
        Route::get("/disable/{id}", 'DriverController@disable');
        Route::post('/add', 'DriverController@add');
        Route::post('/change_password', 'DriverController@password_change');
    });

    Route::prefix('api-settings')->group(function () {
        Route::get('/', 'SettingsController@api_settings');
        Route::post('/', 'SettingsController@store_settings');
    });

    Route::prefix('calendar')->group(function () {
        Route::get('/', 'BookingsController@calendar');

        Route::prefix('event')->group(function () {
            Route::get('/{id}', 'BookingsController@calendar_event');
            Route::get('/calendar/{id}', 'BookingsController@calendar_event');
            Route::get('/service/{id}', 'BookingsController@service_view');
        });
    });

    Route::prefix('fare-settings')->group(function () {
        Route::get('/', 'SettingsController@fare_settings');
        Route::post('/', 'SettingsController@store_fareSettings');
    });

    Route::get('vehicle-reviews', 'VehiclesController@vehicle_review_index')->name('vehicle_reviews')->middleware('permission:vehicle-inspection-read');
    Route::get('vehicle-review/{id}/edit', 'VehiclesController@review_edit')->middleware('permission:vehicle-inspection-update');
    Route::get('driver-logs', 'DriverLogController@driver_logs')->middleware('permission:driver-log-read');
    Route::get('work_order/logs', 'WorkOrdersController@logs');
    //maps
    Route::get('single-driver/{id}', 'DriversController@single_driver');
    Route::get('driver-maps/', 'DriversController@driver_maps');
    Route::get('markers/', 'DriversController@markers');
    Route::get('track-driver/{id}', 'DriversController@track_driver');
    // Route::get('print-bookings', 'BookingsController@print_bookings');
    Route::get('reviews', 'ReviewRatings@index');
    Route::get('contact-us', 'ContactUs@index');
    Route::get('fb', 'SettingsController@fb_create')->name('fb');
    Route::post('firebase-settings', 'SettingsController@firebase');
    Route::post('store-key', 'SettingsController@store_key');
    Route::get('test-key', 'SettingsController@test_key');
    Route::post('store-api', 'SettingsController@store_api');
    Route::post('/income_records', 'Income@income_records');
    Route::post('/expense_records', 'ExpenseController@expense_records');
    Route::post('/store_insurance', 'VehiclesController@store_insurance');
    Route::get('vehicle/event/{id}', 'VehiclesController@view_event');
    Route::post('assignDriver', 'VehiclesController@assign_driver');
    Route::post('/prev-address', 'BookingsController@prev_address');
    Route::get('print/{id}', 'BookingsController@print');
    // Route::get('/stock/add/{id}', 'StockController@add');
    Route::post('/customer/ajax_save', 'CustomersController@ajax_store')->name('customers.ajax_store');
    Route::get("/bookings_calendar", 'BookingsController@calendar_view')->name("bookings.calendar");
    Route::post('/searchvehicles/search', 'SearchvehiclesController@search');
    Route::post('/searchdrivers/search', 'SearchdriversController@search');
    Route::post('/get_driver', 'BookingsController@get_driver');
    Route::post('/get_vehicle', 'BookingsController@get_vehicle');
    Route::get("/send-email", "SettingsController@send_email");
    Route::post("/email-settings", "SettingsController@email_settings");
    Route::get("/set-email", "SettingsController@set_email");
    Route::post("/set-content/{type}", "SettingsController@set_content");
    Route::post('enable-mail', 'SettingsController@enable_mail');

    Route::group(['prefix' => 'service-reminder'], function () {
        Route::get('/', 'ServiceReminderController@index')->middleware('permission:service-read')->name('service-reminder.index');
        Route::post('/', 'ServiceReminderController@store')->middleware('permission:service-create')->name('service-reminder.store');
        Route::get('/create', 'ServiceReminderController@create')->middleware('permission:service-create')->name('service-reminder.create');
        Route::patch('/{id}', 'ServiceReminderController@update')->middleware('permission:service-update')->name('service-reminder.update');
        Route::delete('/{id}', 'ServiceReminderController@destroy')->middleware('permission:service-delete')->name('service-reminder.destroy');
        Route::get('/{id}/edit', 'ServiceReminderController@edit')->middleware('permission:service-update')->name('service-reminder.edit');
    });

//    Route::resource('service-item', 'ServiceItemsController');
    Route::group(['prefix' => 'service-item'], function () {
        Route::get('/', 'ServiceItemsController@index')->middleware('permission:service-item-read')->name('service-item.index');
        Route::post('/', 'ServiceItemsController@store')->middleware('permission:service-item-create')->name('service-item.store');
        Route::get('/create', 'ServiceItemsController@create')->middleware('permission:service-item-create')->name('service-item.create');
        Route::patch('/{id}', 'ServiceItemsController@update')->middleware('permission:service-item-update')->name('service-item.update');
        Route::delete('/{id}', 'ServiceItemsController@destroy')->middleware('permission:service-item-delete')->name('service-item.destroy');
        Route::get('/{id}/edit', 'ServiceItemsController@edit')->middleware('permission:service-item-update')->name('service-item.edit');
    });

//    Route::resource('/vehicle_group', 'VehicleGroupController');
    Route::group(['prefix' => 'vehicle_group'], function () {
        Route::get('/', 'VehicleGroupController@index')->middleware('permission:vehicle-group-read')->name('vehicle_group.index');
        Route::post('/', 'VehicleGroupController@store')->middleware('permission:vehicle-group-create')->name('vehicle_group.store');
        Route::get('/create', 'VehicleGroupController@create')->middleware('permission:vehicle-group-create')->name('vehicle_group.create');
        Route::patch('/{id}', 'VehicleGroupController@update')->middleware('permission:vehicle-group-update')->name('vehicle_group.update');
        Route::delete('/{id}', 'VehicleGroupController@destroy')->middleware('permission:vehicle-group-delete')->name('vehicle_group.destroy');
        Route::get('/{id}/edit', 'VehicleGroupController@edit')->middleware('permission:vehicle-group-update')->name('vehicle_group.edit');
    });

    Route::resource('/acquisition', 'AcquisitionController');
    Route::resource('/income', 'Income');
//    Route::resource('/settings', 'SettingsController');
    Route::group(['prefix' => 'settings'], function () {
        Route::get('/', 'SettingsController@index')->name('settings.index');
        Route::post('/store', 'SettingsController@store')->name('settings.store');
        Route::get('/create', 'SettingsController@create')->name('settings.create');
        Route::patch('/{id}', 'SettingsController@update')->middleware('permission:setting-update')->name('settings.update');
        Route::delete('/{id}', 'SettingsController@destroy')->name('settings.destroy');
        Route::get('/{id}/edit', 'SettingsController@edit')->middleware('permission:setting-update')->name('settings.edit');
    });

    Route::resource('/truck', 'TruckController');
//    Route::resource('parts-category', 'PartsCategoryController');
    Route::group(['prefix' => 'parts-category'], function () {
        Route::get('/', 'PartsCategoryController@index')->middleware('permission:part-category-read')->name('parts-category.index');
        Route::post('/', 'PartsCategoryController@store')->middleware('permission:part-category-create')->name('parts-category.store');
        Route::get('/create', 'PartsCategoryController@create')->middleware('permission:part-category-create')->name('parts-category.create');
        Route::patch('/{id}', 'PartsCategoryController@update')->middleware('permission:part-category-update')->name('parts-category.update');
        Route::delete('/{id}', 'PartsCategoryController@destroy')->middleware('permission:part-category-delete')->name('parts-category.destroy');
        Route::get('/{id}/edit', 'PartsCategoryController@edit')->middleware('permission:part-category-update')->name('parts-category.edit');
    });

//    Route::resource('/vehicle-types', 'VehicleTypeController');
    Route::group(['prefix' => 'vehicle-types'], function () {
        Route::get('/', 'VehicleTypeController@index')->middleware('permission:vehicle-type-read')->name('vehicle-types.index');
        Route::post('/', 'VehicleTypeController@store')->middleware('permission:vehicle-type-create')->name('vehicle-types.store');
        Route::get('/create', 'VehicleTypeController@create')->middleware('permission:vehicle-type-create')->name('vehicle-types.create');
        Route::patch('/{id}', 'VehicleTypeController@update')->middleware('permission:vehicle-type-update')->name('vehicle-types.update');
        Route::delete('/{id}', 'VehicleTypeController@destroy')->middleware('permission:vehicle-type-delete')->name('vehicle-types.destroy');
        Route::get('/{id}/edit', 'VehicleTypeController@edit')->middleware('permission:vehicle-type-update')->name('vehicle-types.edit');
        Route::post('/{id}/approve', 'VehicleTypeController@approve')->middleware('permission:vehicle-type-update');
    });
//    Route::resource('/customers', 'CustomersController');
    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', 'CustomersController@index')->middleware('permission:customer-read')->name('customers.index');
        Route::post('/', 'CustomersController@store')->middleware('permission:customer-create')->name('customers.store');
        Route::get('/create', 'CustomersController@create')->middleware('permission:customer-create')->name('customers.create');
        Route::patch('/{id}', 'CustomersController@update')->middleware('permission:customer-update')->name('customers.update');
        Route::post('/{id}/approve', 'CustomersController@approve')->middleware('permission:customer-update');
        Route::delete('/{id}', 'CustomersController@destroy')->middleware('permission:customer-delete')->name('customers.destroy');
        Route::get('/{id}/edit', 'CustomersController@edit')->middleware('permission:customer-update')->name('customers.edit');
        Route::post('/change_password', 'CustomersController@password_change');
    });

    Route::group(['prefix' => 'drivers'], function () {
        Route::get('/', 'DriverController@index')->middleware('permission:driver-read')->name('drivers.index');
        Route::post('/', 'DriverController@store')->middleware('permission:driver-create')->name('drivers.store');
        Route::get('/create', 'DriverController@create')->middleware('permission:driver-create')->name('drivers.create');
        Route::patch('/{id}', 'DriverController@update')->middleware('permission:driver-update')->name('drivers.update');
        Route::delete('/{id}', 'DriverController@destroy')->middleware('permission:driver-delete')->name('drivers.destroy');
        Route::get('/{id}/edit', 'DriverController@edit')->middleware('permission:driver-update')->name('drivers.edit');
        Route::post('/{id}/approve', 'DriverController@approve')->middleware('permission:driver-approve');
    });
//    Route::resource('/parts', 'PartsController');
    Route::group(['prefix' => 'parts'], function () {
        Route::get('/', 'PartsController@index')->middleware('permission:part-read')->name('parts.index');
        Route::post('/', 'PartsController@store')->middleware('permission:part-create')->name('parts.store');
        Route::get('/create', 'PartsController@create')->middleware('permission:part-create')->name('parts.create');
        Route::patch('/{id}', 'PartsController@update')->middleware('permission:part-update')->name('parts.update');
        Route::delete('/{id}', 'PartsController@destroy')->middleware('permission:part-delete')->name('parts.destroy');
        Route::get('/{id}/edit', 'PartsController@edit')->middleware('permission:part-update')->name('parts.edit');
    });

    Route::resource('/work_order', 'WorkOrdersController');
    Route::resource('/bookings', 'BookingsController');
    Route::resource('/expense', 'ExpenseController');
    Route::resource('/expensecategories', 'ExpenseCategories');
    Route::resource('/incomecategories', 'IncomeCategories');
    Route::resource('/searchdrivers', 'SearchdriversController');
    Route::resource('/searchvehicles', 'SearchvehiclesController');

    Route::prefix('delivery')->group(function () {
        Route::get('/', 'DeliveryController@index')->middleware('permission:delivery-read')->name('delivery.index');
        Route::get('/create', 'DeliveryController@create')->middleware('permission:delivery-create')->name('delivery.create');
        Route::post('/store', 'DeliveryController@store')->middleware('permission:delivery-create')->name('delivery.store');
        Route::get('/detail','DeliveryController@detail')->middleware('permission:delivery-read')->name('delivery.detail');
        Route::get('/{id}/edit', 'DeliveryController@edit')->middleware('permission:delivery-update')->name('delivery.edit');
        Route::post('{id}/update', 'DeliveryController@update')->middleware('permission:delivery-update')->name('delivery.update');
        Route::post('/{id}/confirm', 'DeliveryController@confirmDelivery')->middleware('permission:delivery-confirm')->name('delivery.confirm');
        Route::post('/{id}/approve', 'DeliveryController@approveDelivery')->middleware('permission:delivery-approve')->name('delivery.approve');
        Route::post('/{id}/cancel', 'DeliveryController@cancelDelivery')->middleware('permission:delivery-cancel')->name('delivery.cancel');
        Route::post('/{id}/start_delivery', 'DeliveryController@startDelivery')->middleware('permission:delivery-approve');
        Route::post('/{id}/complete', 'DeliveryController@completeDelivery')->middleware('permission:delivery-complete');
        //Route::delete('/{id}', 'DeliveryController@destroy')->middleware('permission:delivery-delete')->name('delivery.delete');
        Route::get('/list', 'DeliveryController@list')->middleware('permission:delivery-read')->name('delivery.list');
    });

    Route::prefix('issue')->group(function () {
        Route::post('/delivery/{delivery_id}', 'IssueController@createDelivery')->middleware('permission:issue-create');
        Route::post('/booking/{booking_id}', 'IssueController@createBooking')->middleware('permission:issue-create');
        Route::post('/order_delivery/{order_id}', 'IssueController@createSaleOrderDelivery')->middleware('permission:issue-create');
        Route::post('/order_booking/{order_id}', 'IssueController@createSaleOrderBooking')->middleware('permission:issue-create');
    });

    Route::prefix('notifications')->group(function () {
        Route::get('', 'NotificationController@index');
    });

    Route::prefix('orders')->group(function () {
        Route::post('/{id}/arrive', 'SaleOrderController@arrive');
        Route::post('/{id}/approaching', 'SaleOrderController@approaching');
        Route::post('/{id}/discharge', 'SaleOrderController@discharge');
        Route::post('/{id}/complete', 'SaleOrderController@complete');
    });
});

Route::group(['middleware' => ['lang_check', 'auth']], function () {
    Route::prefix('changepassword')->group(function () {
        Route::get('/{id}', 'UtilityController@change');
        Route::post('/{id}', 'UtilityController@change_post');
    });

    Route::prefix('change-details')->group(function () {
        Route::get('/{id}', 'UtilityController@changepass')->name("changepass");
        Route::post('/{id}', 'UtilityController@changepassword')->name("changepass");
    });

    Route::post('/change_password', 'UtilityController@password_change');
    Route::resource('/notes', 'NotesController');
    Route::get('/my_bookings', 'DriversController@my_bookings')->name('my_bookings');

    // driver reports
    Route::prefix('driver-reports')->group(function () {
        Route::prefix('yearly')->group(function () {
            Route::get("/", "DriversController@yearly")->name("dreports.yearly");
            Route::post("/", "DriversController@yearly_post")->name("dreports.yearly");
        });
        Route::prefix('monthly')->group(function () {
            Route::get("/", "DriversController@monthly")->name("dreports.monthly");
            Route::post("/", "DriversController@monthly_post")->name("dreports.monthly");
        });
    });

    Route::get('/addresses', 'AddressController@index');
    Route::resource('/cancel-reason', 'ReasonController');

    Route::group(['prefix' => 'users'], function () {
        Route::get('/', 'UsersController@index')->middleware('permission:user-read')->name('users.index');
        Route::post('/', 'UsersController@store')->middleware('permission:user-create')->name('users.store');
        Route::get('/create', 'UsersController@create')->middleware('permission:user-create')->name('users.create');
        Route::post('/{id}', 'UsersController@update')->middleware('permission:user-update')->name('users.update');
        Route::delete('/{user}', 'UsersController@destroy')->middleware('permission:user-delete')->name('users.destroy');
        Route::get('/{user}/edit', 'UsersController@edit')->middleware('permission:user-update')->name('users.edit');
        Route::post('/change_password', 'UsersController@password_change');
        Route::post('/{id}/approve', 'UsersController@approve')->middleware('permission:user-approve');
    });

    Route::group(['prefix' => 'maintenance'], function () {
        Route::get('/', 'MaintenanceController@index')->middleware('permission:maintenance-read')->name('maintenance.index');
        Route::post('/store', 'MaintenanceController@store')->middleware('permission:maintenance-create')->name('maintenance.store');
        Route::get('/create', 'MaintenanceController@create')->middleware('permission:maintenance-create')->name('maintenance.create');
        Route::post('/update', 'MaintenanceController@update')->middleware('permission:maintenance-update')->name('maintenance.update');
        Route::delete('/{id}', 'MaintenanceController@destroy')->middleware('permission:maintenance-delete')->name('maintenance.destroy');
        Route::get('/{user}/edit', 'MaintenanceController@edit')->middleware('permission:maintenance-update')->name('maintenance.edit');
        Route::post('/{id}/approve', 'MaintenanceController@approve')->middleware('permission:maintenance-update');
    });

    Route::group(['prefix' => 'repair_issue'], function () {
        Route::get('/', 'RepairIssueController@index')->middleware('permission:repair-issue-read')->name('repair_issue.index');
        Route::get('/create','RepairIssueController@create')->middleware('permission:repair-issue-create')->name('repair_issue.create');
        Route::post('/store', 'RepairIssueController@store')->middleware('permission:repair-issue-create')->name('repair_issue.store');
        Route::post('/update', 'RepairIssueController@update')->middleware('permission:repair-issue-update')->name('repair_issue.update');
        Route::delete('/{id}', 'RepairIssueController@destroy')->middleware('permission:repair-issue-delete')->name('repair_issue.destroy');
        Route::get('/{id}/edit', 'RepairIssueController@edit')->middleware('permission:repair-issue-update')->name('repair_issue.edit');
        Route::post('/{id}/approve', 'RepairIssueController@approve')->middleware('permission:repair-issue-approve');
    });

    Route::group(['prefix' => 'station_type'], function () {
        Route::get('/', 'StationTypeController@index')->middleware('permission:station-type-read');
        Route::get('/create','StationTypeController@create')->middleware('permission:station-type-create');
        Route::post('/store', 'StationTypeController@store')->middleware('permission:station-type-create');
        Route::post('/update', 'StationTypeController@update')->middleware('permission:station-type-update');
        Route::delete('/{id}', 'StationTypeController@destroy')->middleware('permission:station-type-delete');
        Route::get('/{id}/edit', 'StationTypeController@edit')->middleware('permission:station-type-update');
        Route::post('/{id}/approve', 'StationTypeController@approve')->middleware('permission:station-type-approve');
    });

    Route::group(['prefix' => 'vendors'], function () {
        Route::get('/', 'VendorController@index')->middleware('permission:vendor-read')->name('vendors.index');
        Route::post('/create', 'VendorController@store')->middleware('permission:vendor-create')->name('vendors.store');
        Route::get('/create', 'VendorController@create')->middleware('permission:vendor-create')->name('vendors.create');
        Route::post('/update', 'VendorController@update')->middleware('permission:vendor-update')->name('vendors.update');
        Route::delete('/{id}', 'VendorController@destroy')->middleware('permission:vendor-delete')->name('vendors.destroy');
        Route::get('/{id}/edit', 'VendorController@edit')->middleware('permission:vendor-update')->name('vendors.edit');
        Route::post('/{id}/approve', 'VendorController@approve')->middleware('permission:vendor-approve');
    });

    Route::group(['prefix' => 'maintenance_vendor'], function () {
        Route::post('/', 'MaintenanceVendorController@store')->middleware('permission:maintenance-update')->name('maintenance_vendor.store');
        Route::patch('/{id}', 'MaintenanceVendorController@update')->middleware('permission:maintenance-update')->name('maintenance_vendor.update');;
        Route::delete('/{id}', 'MaintenanceVendorController@destroy')->middleware('permission:station-update')->name('maintenance_vendor.destroy');
    });
});
