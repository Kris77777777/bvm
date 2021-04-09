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
Route::get('/verify/{email}', 'ForgotPasswordController@verify');
Route::post('/verify', 'ForgotPasswordController@submitVerify')->name('verify');

Route::get('/reset/{email}/{token}', 'ForgotPasswordController@reset');
Route::post('/reset', 'ForgotPasswordController@submitResetPassword')->name('reset');

Route::group(['middleware' => ['lang_check', 'auth', 'officeadmin']], function () {
    Route::prefix('reports')->group(function () {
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

        Route::get("vehicle", "ReportsController@vehicle")->name("reports.vehicle");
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

    Route::prefix('vehicle')->group(function () {
        Route::get('print-vehicle-review/{id}', 'VehiclesController@print_vehicle_review')->middleware('permission:vehicle-inspection-read');
        Route::get('view-vehicle-review/{id}', 'VehiclesController@view_vehicle_review')->middleware('permission:vehicle-inspection-read');
        Route::get('vehicle-reviews-create', 'VehiclesController@vehicle_review')->middleware('permission:vehicle-inspection-create');
        Route::post('vehicle-review-update', 'VehiclesController@update_vehicle_review')->middleware('permission:vehicle-inspection-update');
        Route::post('store-vehicle-review', 'VehiclesController@store_vehicle_review')->middleware('permission:vehicle-inspection-create');
        Route::delete('delete-vehicle-review/{id}', 'VehiclesController@destroy_vehicle_review')->middleware('permission:vehicle-inspection-delete');
        Route::get('/{id}/compartment', 'VehiclesController@compartment');

        Route::prefix('compartment')->group(function () {
            Route::post('/add', 'VehiclesController@storeCompartment');
            Route::post('/{id}/update', 'VehiclesController@updateCompartment');
            Route::post('/{id}/delete', 'VehiclesController@destroyCompartment');
        });
    });

    Route::group(['prefix' => 'vehicles'], function () {
        Route::get('/', 'VehiclesController@index')->middleware('permission:vehicle-read')->name('vehicles.index');
        Route::post('/store', 'VehiclesController@store')->middleware('permission:vehicle-create')->name('vehicles.store');
        Route::get('/create', 'VehiclesController@create')->middleware('permission:vehicle-create')->name('vehicles.create');
        Route::patch('/{id}', 'VehiclesController@update')->middleware('permission:vehicle-update')->name('vehicles.update');
        Route::delete('/{id}', 'VehiclesController@destroy')->middleware('permission:vehicle-delete')->name('vehicles.destroy');
        Route::get('/{id}/edit', 'VehiclesController@edit')->middleware('permission:vehicle-update')->name('vehicles.edit');
        Route::post('/{id}/approve', 'VehiclesController@approve')->middleware('permission:vehicle-update');
        Route::get('/{id}/compartment/create', 'VehiclesController@createCompartment');
        Route::get('/{id}/compartment/{compartment_id}/edit', 'VehiclesController@editCompartment');

    });

    //vehicle inspection
    Route::group(['prefix' => 'vehicle-inspection'], function () {
        Route::get('/', 'VehicleInspectionController@index')->middleware('permission:vehicle-inspection-read');
        Route::get('/create', 'VehicleInspectionController@create')->middleware('permission:vehicle-inspection-create');
        Route::post('/', 'VehicleInspectionController@store')->middleware('permission:vehicle-inspection-create');
        Route::get('/{id}/edit', 'VehicleInspectionController@show')->middleware('permission:vehicle-inspection-read');
        Route::patch('/{id}', 'VehicleInspectionController@update')->middleware('permission:vehicle-inspection-update');
        Route::delete('/{id}', 'VehicleInspectionController@destroy')->middleware('permission:vehicle-inspection-delete');
        Route::post('/checked/{id}', 'VehicleInspectionController@checked')->middleware('permission:vehicle-inspection-checked');
        Route::post('/approve/{id}', 'VehicleInspectionController@approve')->middleware('permission:vehicle-inspection-approve');
    });

    //inspection question
    Route::group(['prefix' => 'inspection-question'], function () {
        Route::get('/', 'InspectionQuestionController@index')->middleware('permission:inspection-question-read');
        Route::get('/create', 'InspectionQuestionController@create')->middleware('permission:inspection-question-create');
        Route::post('/', 'InspectionQuestionController@store')->middleware('permission:inspection-question-create');
        Route::get('/{id}/edit', 'InspectionQuestionController@show')->middleware('permission:inspection-question-update');
        Route::patch('/{id}', 'InspectionQuestionController@update')->middleware('permission:inspection-question-update');
        Route::delete('/{id}', 'InspectionQuestionController@destroy')->middleware('permission:inspection-question-delete');
        Route::post('/{id}/approve', 'InspectionQuestionController@approve')->middleware('permission:inspection-question-update');
    });

    //inspection question group
    Route::group(['prefix' => 'inspection-question-group'], function () {
        Route::get('/', 'InspectionQuestionGroupController@index')->middleware('permission:inspection-question-group-read');
        Route::get('/create', 'InspectionQuestionGroupController@create')->middleware('permission:inspection-question-group-create');
        Route::post('/', 'InspectionQuestionGroupController@store')->middleware('permission:inspection-question-group-create');
        Route::get('/{id}/edit', 'InspectionQuestionGroupController@show')->middleware('permission:inspection-question-group-update');
        Route::patch('/{id}', 'InspectionQuestionGroupController@update')->middleware('permission:inspection-question-group-update');
        Route::delete('/{id}', 'InspectionQuestionGroupController@destroy')->middleware('permission:inspection-question-group-delete');
        Route::post('/{id}/approve', 'InspectionQuestionGroupController@approve')->middleware('permission:inspection-question-group-update');
    });

    //daily inspection
    Route::group(['prefix' => 'daily-inspection'], function () {
        Route::get('/', 'DailyInspectionController@index')->middleware('permission:daily-inspection-read');
        Route::get('/create', 'DailyInspectionController@create')->middleware('permission:daily-inspection-create');
        Route::post('/', 'DailyInspectionController@store')->middleware('permission:daily-inspection-create');
        Route::get('/{id}/edit', 'DailyInspectionController@show')->middleware('permission:daily-inspection-read');
        Route::patch('/{id}', 'DailyInspectionController@update')->middleware('permission:daily-inspection-update');
        Route::delete('/{id}', 'DailyInspectionController@destroy')->middleware('permission:daily-inspection-delete');
        Route::post('/checked/{id}', 'DailyInspectionController@checked')->middleware('permission:daily-inspection-checked');
        Route::post('/approve/{id}', 'DailyInspectionController@approve')->middleware('permission:daily-inspection-approve');
    });

    //daily inspection question
    Route::group(['prefix' => 'daily-inspection-question'], function () {
        Route::get('/', 'DailyInspectionQuestionController@index')->middleware('permission:daily-inspection-question-read');
        Route::get('/create', 'DailyInspectionQuestionController@create')->middleware('permission:daily-inspection-question-create');
        Route::post('/', 'DailyInspectionQuestionController@store')->middleware('permission:daily-inspection-question-create');
        Route::get('/{id}/edit', 'DailyInspectionQuestionController@show')->middleware('permission:daily-inspection-question-update');
        Route::patch('/{id}', 'DailyInspectionQuestionController@update')->middleware('permission:daily-inspection-question-update');
        Route::delete('/{id}', 'DailyInspectionQuestionController@destroy')->middleware('permission:daily-inspection-question-delete');
        Route::post('/{id}/approve', 'DailyInspectionQuestionController@approve')->middleware('permission:daily-inspection-question-update');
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
            Route::get('/import_location', 'CustomerLocationController@exportLocation');
            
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
        Route::post('/add', 'DirectionController@store')->middleware('permission:direction-create');
        Route::get('/{id}/edit', 'DirectionController@edit')->middleware('permission:direction-update');
        Route::post('/update', 'DirectionController@update')->middleware('permission:direction-update');
        Route::delete('/{id}', 'DirectionController@destroy')->middleware('permission:direction-delete');
    });

    Route::prefix('product')->group(function () {
        Route::get('/', 'ProductController@index');
        Route::get('/create', 'ProductController@create');
        Route::post('/store', 'ProductController@store');
        Route::get('/{id}/edit', 'ProductController@edit');
        Route::post('/update', 'ProductController@update');
        Route::delete('/{id}', 'ProductController@destroy');
        Route::get('/list', 'ProductController@list');

        Route::prefix('balance')->group(function () {
            Route::post('/store', 'ProductBalanceController@store')->middleware('permission:product-inventory-create');
            Route::post('/status/{id}', 'ProductBalanceController@updateStatus')->middleware('permission:product-inventory-read');
            Route::delete('/{id}', 'ProductBalanceController@destroy')->middleware('permission:product-inventory-delete');
            Route::post('/reserve/{id}', 'ProductBalanceController@updateReserve')->middleware('permission:product-inventory-reserve');
        });
    });

    Route::prefix('discharge')->group(function () {
        Route::get('/', 'DischargeController@index');
        Route::get('/create', 'DischargeController@create');
        Route::post('/store', 'DischargeController@store');
        Route::get('/{id}/edit', 'DischargeController@edit');
        Route::post('/update', 'DischargeController@update');
        Route::delete('/{id}', 'DischargeController@destroy');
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
    });

    Route::prefix('province')->group(function () {
        Route::get('/', 'ProvinceController@index')->middleware('permission:province-read');
        Route::get('/create', 'ProvinceController@create')->middleware('permission:province-create');
        Route::post('/store', 'ProvinceController@store')->middleware('permission:province-create');
        Route::get('/{id}/edit', 'ProvinceController@edit')->middleware('permission:province-update');
        Route::post('/{id}/approve', 'ProvinceController@approve')->middleware('permission:province-update');
        Route::post('/update', 'ProvinceController@update')->middleware('permission:province-update');
        Route::delete('/{id}', 'ProvinceController@destroy')->middleware('permission:province-delete');
    });

    Route::prefix('trip_issue')->group(function () {
        Route::get('/', 'TripIssueController@index')->middleware('permission:trip-issue-read');
        Route::get('/create', 'TripIssueController@create')->middleware('permission:trip-issue-create');
        Route::post('/store', 'TripIssueController@store')->middleware('permission:trip-issue-create');
        Route::get('/{id}/edit', 'TripIssueController@edit')->middleware('permission:trip-issue-update');
        Route::post('/update', 'TripIssueController@update')->middleware('permission:trip-issue-update');;
        Route::delete('/{id}', 'TripIssueController@destroy')->middleware('permission:trip-issue-delete');;
    });

    Route::prefix('station')->group(function () {
        Route::get('/', 'StationController@index')->middleware('permission:station-read');
        Route::get('/create', 'StationController@create')->middleware('permission:station-create');
        Route::post('/store', 'StationController@store')->middleware('permission:station-create');
        Route::get('/{id}/edit', 'StationController@edit')->middleware('permission:station-update');
        Route::post('/update', 'StationController@update')->middleware('permission:station-update');
        Route::delete('/{id}', 'StationController@destroy')->middleware('permission:station-delete');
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
        Route::get("/enable/{id}", 'DriversController@enable');
        Route::get("/disable/{id}", 'DriversController@disable');
        Route::post('/add', 'DriversController@add');
        Route::post('/change_password', 'DriversController@password_change');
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
    Route::get('driver-logs', 'VehiclesController@driver_logs')->middleware('permission:driver-log-read');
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
        Route::post('/', 'SettingsController@store')->name('settings.store');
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
//    Route::resource('/drivers', 'DriversController');
    Route::group(['prefix' => 'drivers'], function () {
        Route::get('/', 'DriversController@index')->middleware('permission:driver-read')->name('drivers.index');
        Route::post('/', 'DriversController@store')->middleware('permission:driver-create')->name('drivers.store');
        Route::get('/create', 'DriversController@create')->middleware('permission:driver-create')->name('drivers.create');
        Route::patch('/{id}', 'DriversController@update')->middleware('permission:driver-update')->name('drivers.update');
        Route::delete('/{id}', 'DriversController@destroy')->middleware('permission:driver-delete')->name('drivers.destroy');
        Route::get('/{id}/edit', 'DriversController@edit')->middleware('permission:driver-update')->name('drivers.edit');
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

    Route::group(['prefix' => 'fuel'], function () {
        Route::get('/', 'FuelController@index')->name('fuel.index');
        Route::post('/store', 'FuelController@store')->name('fuel.store');
        Route::get('/create', 'FuelController@create')->name('fuel.create');
        Route::post('/{id}/update', 'FuelController@update')->name('fuel.update');
        Route::get('/{id}', 'FuelController@destroy')->name('fuel.destroy');
        Route::get('/{id}/edit', 'FuelController@edit')->name('fuel.edit');
        Route::post('/checked/{id}', 'FuelController@checked');
        Route::post('/approve/{id}' , 'FuelController@approve');
    });

    Route::resource('/work_order', 'WorkOrdersController');
    Route::resource('/vendors', 'VendorController');
//    Route::resource('/fuel', 'FuelController');
    Route::resource('/bookings', 'BookingsController');
    Route::resource('/expense', 'ExpenseController');
    Route::resource('/expensecategories', 'ExpenseCategories');
    Route::resource('/incomecategories', 'IncomeCategories');
    Route::resource('/searchdrivers', 'SearchdriversController');
    Route::resource('/searchvehicles', 'SearchvehiclesController');
    // Route::get('/parts-used', 'CompletedServiceController@parts_used');
    // Route::resource('/technician', 'TechnicianController');
    // Route::resource('/notes', 'NotesController');
    // Route::resource('/stock', 'StockController');
    // Route::get('/completed-services', 'WorkOrdersController@completed_service');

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
        Route::post('/{id}/arrived_in_parking', 'DeliveryController@arrivedInParking')->middleware('permission:delivery-confirm');
        //Route::delete('/{id}', 'DeliveryController@destroy')->middleware('permission:delivery-delete')->name('delivery.delete');
        Route::get('/list', 'DeliveryController@list')->middleware('permission:delivery-read')->name('delivery.list');
    });

    Route::prefix('issue')->group(function () {
        Route::post('/delivery/{delivery_id}', 'IssueController@createDelivery')->middleware('permission:issue-create');
        Route::post('/booking/{booking_id}', 'IssueController@createBooking')->middleware('permission:issue-create');
        Route::post('/order_delivery/{order_id}', 'IssueController@createSaleOrderDelivery')->middleware('permission:issue-create');
        Route::post('/order_booking/{order_id}', 'IssueController@createSaleOrderBooking')->middleware('permission:issue-create');
    });

    Route::prefix('feedback')->group(function () {
        Route::post('/delivery/{delivery_id}', 'FeedbackController@createDelivery')->middleware('permission:feedback-create');
        Route::post('/booking/{booking_id}', 'FeedbackController@createBooking')->middleware('permission:feedback-create');
        Route::post('/order_delivery/{order_id}', 'FeedbackController@createSaleOrderDelivery')->middleware('permission:feedback-create');
        Route::post('/order_booking/{booking_id}', 'FeedbackController@createSaleOrderBooking')->middleware('permission:feedback-create');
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
        Route::patch('/{user}', 'UsersController@update')->middleware('permission:user-update')->name('users.update');
        Route::delete('/{user}', 'UsersController@destroy')->middleware('permission:user-delete')->name('users.destroy');
        Route::get('/{user}/edit', 'UsersController@edit')->middleware('permission:user-update')->name('users.edit');
        Route::post('/change_password', 'UsersController@password_change');

    });

    Route::group(['prefix' => 'maintenance'], function () {
        Route::get('/', 'MaintenanceController@index')->middleware('permission:maintenance-read')->name('maintenance.index');
        Route::post('/', 'MaintenanceController@store')->middleware('permission:maintenance-create')->name('maintenance.store');
        Route::get('/create', 'MaintenanceController@create')->middleware('permission:maintenance-create')->name('maintenance.create');
        Route::patch('/{id}', 'MaintenanceController@update')->middleware('permission:maintenance-update')->name('maintenance.update');
        Route::delete('/{id}', 'MaintenanceController@destroy')->middleware('permission:maintenance-delete')->name('maintenance.destroy');
        Route::get('/{user}/edit', 'MaintenanceController@edit')->middleware('permission:maintenance-update')->name('maintenance.edit');
        Route::post('/{id}/approve', 'MaintenanceController@approve')->middleware('permission:maintenance-update');
    });

    Route::group(['prefix' => 'maintenance_type'], function () {
        Route::get('/', 'MaintenanceTypeController@index')->middleware('permission:maintenance-type-read')->name('maintenance_type.index');
        Route::get('/create','MaintenanceTypeController@create')->middleware('permission:maintenance-type-create')->name('maintenance_type.create');
        Route::post('/', 'MaintenanceTypeController@store')->middleware('permission:maintenance-type-create')->name('maintenance_type.store');
        Route::post('/update', 'MaintenanceTypeController@update')->middleware('permission:maintenance-type-update')->name('maintenance_type.update');
        Route::delete('/{id}', 'MaintenanceTypeController@destroy')->middleware('permission:maintenance-type-delete')->name('maintenance_type.destroy');
        Route::get('/{id}/edit', 'MaintenanceTypeController@edit')->middleware('permission:maintenance-type-update')->name('maintenance_type.edit');
    });

//    Route::group(['prefix' => 'station_type'], function () {
//        Route::get('/', 'StationTypeController@index')->middleware('permission:station-type-read')->name('station_type.index');
//        Route::get('/create','StationTypeController@create')->middleware('permission:station-type-read')->name('station_type.create');;
//        Route::post('/', 'StationTypeController@store')->middleware('permission:station-type-create')->name('station_type.store');
//        Route::post('/update', 'StationTypeController@update')->middleware('permission:station-type-update')->name('station_type.update');
//        Route::delete('/{id}', 'StationTypeController@destroy')->middleware('permission:station-type-delete')->name('station_type.destroy');
//        Route::get('/{id}/edit', 'StationTypeController@edit')->middleware('permission:station-type-update')->name('station_type.edit');
//    });

    Route::group(['prefix' => 'station_type'], function () {
        Route::get('/', 'StationTypeController@index')->name('station_type.index');
        Route::get('/create','StationTypeController@create')->name('station_type.create');;
        Route::post('/', 'StationTypeController@store')->name('station_type.store');
        Route::post('/update', 'StationTypeController@update')->name('station_type.update');
        Route::delete('/{id}', 'StationTypeController@destroy')->name('station_type.destroy');
        Route::get('/{id}/edit', 'StationTypeController@edit')->name('station_type.edit');
    });

    Route::group(['prefix' => 'maintenance_vendor'], function () {
        Route::post('/', 'MaintenanceVendorController@store')->middleware('permission:maintenance-update')->name('maintenance_vendor.store');
        Route::patch('/{id}', 'MaintenanceVendorController@update')->middleware('permission:maintenance-update')->name('maintenance_vendor.update');;
        Route::delete('/{id}', 'MaintenanceVendorController@destroy')->middleware('permission:station-update')->name('maintenance_vendor.destroy');
    });
});
