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

Route::get("/", 'HomeController@index')->middleware(['lang_check', 'auth', 'permission:dashboard-read']);
Route::group(['middleware' => ['lang_check', 'auth', 'officeadmin']], function () {
    Route::prefix('reports')->group(function () {
        Route::prefix('income')->group(function () {
            Route::get('/', 'ReportsController@income')->middleware('userpermission:4');
            Route::post('/', 'ReportsController@income_post')->middleware('userpermission:4');
        });

        Route::prefix('expense')->group(function () {
            Route::get('/', 'ReportsController@expense')->middleware('userpermission:4');
            Route::post('/', 'ReportsController@expense_post')->middleware('userpermission:4');
        });

        Route::prefix('vendors')->group(function () {
            Route::get("/", "ReportsController@vendors")->name("reports.vendors")->middleware('userpermission:4');
            Route::post("/", "ReportsController@vendors_post")->name("reports.vendors")->middleware('userpermission:4');
        });

        Route::prefix('drivers')->group(function () {
            Route::get("/", "ReportsController@drivers")->name("reports.drivers")->middleware('userpermission:4');
            Route::post("/", "ReportsController@drivers_post")->name("reports.drivers")->middleware('userpermission:4');
        });

        Route::prefix('customers')->group(function () {
            Route::get("/", "ReportsController@customers")->name("reports.customers")->middleware('userpermission:4');
            Route::post("/", "ReportsController@customers_post")->name("reports.customers")->middleware('userpermission:4');
        });

        Route::prefix('users')->group(function () {
            Route::get("/", "ReportsController@users")->name("reports.users")->middleware('userpermission:4');
            Route::post("/", "ReportsController@users_post")->name("reports.users")->middleware('userpermission:4');
        });

        Route::prefix('yearly')->group(function () {
            Route::get("/", "ReportsController@yearly")->name("reports.yearly")->middleware('userpermission:4');
            Route::post("/", "ReportsController@yearly_post")->name("reports.yearly")->middleware('userpermission:4');
        });

        Route::get("vehicle", "ReportsController@vehicle")->name("reports.vehicle");
        Route::post("booking", "ReportsController@booking_post")->name("reports.booking")->middleware('userpermission:4');
        Route::post("fuel", "ReportsController@fuel_post")->name("reports.fuel")->middleware('userpermission:4');
        Route::get("fuel", "ReportsController@fuel")->name("reports.fuel")->middleware('userpermission:4');
        // Route::get("parts", "ReportsController@parts")->name("reports.parts");
        Route::get("booking", "ReportsController@booking")->name("reports.booking")->middleware('userpermission:4');
        Route::get("delinquent", "ReportsController@delinquent")->name("reports.delinquent")->middleware('userpermission:4');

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
        Route::get("monthly", "ReportsController@monthly")->name("reports.monthly")->middleware('userpermission:4');
        Route::post("monthly", "ReportsController@monthly_post")->name("reports.monthly")->middleware('userpermission:4');
        // Route::post("parts", "ReportsController@parts_post")->name("reports.parts");
        Route::post("delinquent", "ReportsController@delinquent_post")->name("reports.delinquent")->middleware('userpermission:4');
    });

    Route::prefix('vehicle')->group(function () {
        Route::get('print-vehicle-review/{id}', 'VehiclesController@print_vehicle_review')->middleware('userpermission:1');
        Route::get('view-vehicle-review/{id}', 'VehiclesController@view_vehicle_review')->middleware('userpermission:1');
        Route::get('vehicle-reviews-create', 'VehiclesController@vehicle_review')->middleware('userpermission:1');
        Route::post('vehicle-review-update', 'VehiclesController@update_vehicle_review')->middleware('userpermission:1');
        Route::post('store-vehicle-review', 'VehiclesController@store_vehicle_review')->middleware('userpermission:1');
        Route::delete('delete-vehicle-review/{id}', 'VehiclesController@destroy_vehicle_review')->middleware('userpermission:1');
        Route::get('/{id}/compartment', 'VehiclesController@compartment');
        Route::post('vehicle-compartment/add', 'VehiclesController@createCompartment');

        Route::prefix('compartment')->group(function () {
            Route::get('/{id}/edit', 'VehiclesController@editCompartment');
            Route::post('/{id}/update', 'VehiclesController@updateCompartment');
            Route::post('/{id}/delete', 'VehiclesController@destroyCompartment');
        });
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

        Route::get('/listAll', 'CustomersController@listAll');
    });

    Route::prefix('direction')->group(function () {
        Route::get('/', 'DirectionController@index');
        Route::get('/create', 'DirectionController@create');
        Route::post('/add', 'DirectionController@store');
        Route::get('/{id}/edit', 'DirectionController@edit');
        Route::post('/update', 'DirectionController@update');
        Route::delete('/{id}', 'DirectionController@destroy');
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
            Route::post('/store', 'ProductBalanceController@store');
            Route::post('/status/{id}', 'ProductBalanceController@updateStatus');
            Route::delete('/{id}', 'ProductBalanceController@destroy');
        });
    });

    Route::prefix('tank')->group(function () {
        Route::get('/', 'TankController@index');
        Route::get('/create', 'TankController@create');
        Route::post('/store', 'TankController@store');
        Route::get('/{id}/edit', 'TankController@edit');
        Route::post('/update', 'TankController@update');
        Route::delete('/{id}', 'TankController@destroy');
    });

    //role
    Route::group(['prefix' => 'roles'], function () {
        Route::get('/', 'RoleController@index');
        Route::get('/create', 'RoleController@create');
        Route::post('/', 'RoleController@store');
        Route::get('/{id}/edit', 'RoleController@show');
        Route::put('/{id}', 'RoleController@update');
        Route::delete('/{id}', 'RoleController@destroy');
        Route::post('/{id}/status', 'RoleController@updateStatus');
    });

    Route::prefix('province')->group(function () {
        Route::get('/', 'ProvinceController@index');
        Route::get('/create', 'ProvinceController@create');
        Route::post('/store', 'ProvinceController@store');
        Route::get('/{id}/edit', 'ProvinceController@edit');
        Route::post('/update', 'ProvinceController@update');
        Route::delete('/{id}', 'ProvinceController@destroy');
    });

    Route::prefix('trip_issue')->group(function () {
        Route::get('/', 'TripIssueController@index');
        Route::get('/create', 'TripIssueController@create');
        Route::post('/store', 'TripIssueController@store');
        Route::get('/{id}/edit', 'TripIssueController@edit');
        Route::post('/update', 'TripIssueController@update');
        Route::delete('/{id}', 'TripIssueController@destroy');
    });

    Route::prefix('station')->group(function () {
        Route::get('/', 'StationController@index');
        Route::get('/create', 'StationController@create');
        Route::post('/store', 'StationController@store');
        Route::get('/{id}/edit', 'StationController@edit');
        Route::post('/update', 'StationController@update');
        Route::delete('/{id}', 'StationController@destroy');
    });

    Route::prefix('booking')->group(function () {
        Route::get('/', 'BookingController@index');
        Route::get('/{id}/edit', 'BookingController@edit');
        Route::post('{id}/update', 'BookingController@update');
        Route::get('/create', 'BookingController@create');
        Route::post('/store', 'BookingController@store');
        Route::delete('/{id}', 'BookingController@destroy');
        Route::post('/{id}/cancel', 'BookingController@cancelBooking');
        Route::post('/{id}/confirm', 'BookingController@confirmBooking');
        Route::get('/{id}/quickbooking', 'BookingController@quickBooking');
        Route::get('/list_quick_booking_info', 'BookingController@listQuickBooking');
        Route::get('/{id}/detail', 'BookingController@detail');
        Route::get('/print_booking', 'BookingController@printBooking');
        Route::get('/print_booking/{id}','BookingController@print');

        Route::prefix('truck')->group(function () {
            Route::get('/list_suggestion', 'BookingController@listSuggestionDriver');
            Route::get('/list_suggestion_by_booking', 'BookingController@listSuggestionDriverByBooking');
        });
    });

    Route::prefix('bookings')->group(function () {
        Route::get('/receipt/{id}', 'BookingsController@receipt')->middleware('userpermission:3');
        Route::get('/payment/{id}', 'BookingsController@payment')->middleware('userpermission:3');

        Route::prefix('complete')->group(function () {
            Route::post('/', 'BookingsController@complete_post')->name("bookings.complete");
            Route::get('/', 'BookingsController@complete_post')->name("bookings.complete")->middleware('userpermission:3');
            Route::get('/{id}', 'BookingsController@complete')->middleware('userpermission:3');
        });
    });

    Route::prefix('drivers')->group(function () {
        Route::get("/enable/{id}", 'DriversController@enable');
        Route::get("/disable/{id}", 'DriversController@disable');
        Route::post('/add', 'DriversController@add');
    });

    Route::prefix('api-settings')->group(function () {
        Route::get('/', 'SettingsController@api_settings')->middleware('userpermission:S');
        Route::post('/', 'SettingsController@store_settings')->middleware('userpermission:S');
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
        Route::get('/', 'SettingsController@fare_settings')->middleware('userpermission:S');
        Route::post('/', 'SettingsController@store_fareSettings')->middleware('userpermission:S');
    });

    Route::get('vehicle-reviews', 'VehiclesController@vehicle_review_index')->name('vehicle_reviews')->middleware('userpermission:1');
    Route::get('vehicle-review/{id}/edit', 'VehiclesController@review_edit')->middleware('userpermission:1');
    Route::get('driver-logs', 'VehiclesController@driver_logs')->middleware('userpermission:1');
    Route::get('work_order/logs', 'WorkOrdersController@logs')->middleware('userpermission:7');
    //maps
    Route::get('single-driver/{id}', 'DriversController@single_driver');
    Route::get('driver-maps/', 'DriversController@driver_maps')->middleware('userpermission:12');
    Route::get('markers/', 'DriversController@markers');
    Route::get('track-driver/{id}', 'DriversController@track_driver');
    // Route::get('print-bookings', 'BookingsController@print_bookings');
    Route::get('reviews', 'ReviewRatings@index')->middleware('userpermission:10');
    Route::get('contact-us', 'ContactUs@index')->middleware('userpermission:11');
    Route::get('fb', 'SettingsController@fb_create')->name('fb');
    Route::post('firebase-settings', 'SettingsController@firebase')->middleware('userpermission:S');
    Route::post('store-key', 'SettingsController@store_key')->middleware('userpermission:S');
    Route::get('test-key', 'SettingsController@test_key')->middleware('userpermission:S');
    Route::post('store-api', 'SettingsController@store_api')->middleware('userpermission:S');
    Route::post('/income_records', 'Income@income_records')->middleware('userpermission:2');
    Route::post('/expense_records', 'ExpenseController@expense_records')->middleware('userpermission:2');
    Route::post('/store_insurance', 'VehiclesController@store_insurance');
    Route::get('vehicle/event/{id}', 'VehiclesController@view_event')->middleware('userpermission:1');
    Route::post('assignDriver', 'VehiclesController@assign_driver');
    Route::post('/prev-address', 'BookingsController@prev_address');
    Route::get('print/{id}', 'BookingsController@print')->middleware('userpermission:3');
    // Route::get('/stock/add/{id}', 'StockController@add');
    Route::post('/customer/ajax_save', 'CustomersController@ajax_store')->name('customers.ajax_store');
    Route::get("/bookings_calendar", 'BookingsController@calendar_view')->name("bookings.calendar")->middleware('userpermission:3');
    Route::post('/searchvehicles/search', 'SearchvehiclesController@search');
    Route::post('/searchdrivers/search', 'SearchdriversController@search');
    Route::post('/get_driver', 'BookingsController@get_driver');
    Route::post('/get_vehicle', 'BookingsController@get_vehicle');
    Route::get("/send-email", "SettingsController@send_email")->middleware('userpermission:S');
    Route::post("/email-settings", "SettingsController@email_settings")->middleware('userpermission:S');
    Route::get("/set-email", "SettingsController@set_email")->middleware('userpermission:S');
    Route::post("/set-content/{type}", "SettingsController@set_content")->middleware('userpermission:S');
    Route::post('enable-mail', 'SettingsController@enable_mail')->middleware('userpermission:S  ');

    //resource route
    Route::resource('service-reminder', 'ServiceReminderController')->middleware('userpermission:9');
    Route::resource('service-item', 'ServiceItemsController')->middleware('userpermission:9');
    Route::resource('/vehicle_group', 'VehicleGroupController')->middleware('userpermission:1');
    Route::resource('/acquisition', 'AcquisitionController');
    Route::resource('/income', 'Income')->middleware('userpermission:2');
    Route::resource('/settings', 'SettingsController')->middleware('userpermission:S');
    Route::resource('/truck', 'TruckController');
    Route::resource('parts-category', 'PartsCategoryController')->middleware('userpermission:14');
    Route::resource('/vehicles', 'VehiclesController')->middleware('userpermission:1');
    Route::resource('/vehicle-types', 'VehicleTypeController')->middleware('userpermission:1');
    Route::resource('/work_order', 'WorkOrdersController')->middleware('userpermission:7');
    Route::resource('/vendors', 'VendorController')->middleware('userpermission:6');
    Route::resource('/fuel', 'FuelController')->middleware('userpermission:5');
    Route::resource('/drivers', 'DriversController')->middleware('userpermission:0');
    Route::resource('/parts', 'PartsController')->middleware('userpermission:14');
    Route::resource('/bookings', 'BookingsController')->middleware('userpermission:3');
    Route::resource('/customers', 'CustomersController')->middleware('userpermission:0');
    Route::resource('/expense', 'ExpenseController')->middleware('userpermission:2');
    Route::resource('/expensecategories', 'ExpenseCategories')->middleware('userpermission:S');
    Route::resource('/incomecategories', 'IncomeCategories')->middleware('userpermission:S');
    Route::resource('/searchdrivers', 'SearchdriversController');
    Route::resource('/searchvehicles', 'SearchvehiclesController');
    // Route::get('/parts-used', 'CompletedServiceController@parts_used');
    // Route::resource('/technician', 'TechnicianController');
    // Route::resource('/notes', 'NotesController');
    // Route::resource('/stock', 'StockController');
    // Route::get('/completed-services', 'WorkOrdersController@completed_service');

    Route::prefix('prepare_delivery')->group(function () {
        Route::get('/', 'PrepareDeliveryController@index');
        Route::get('/create', 'PrepareDeliveryController@create');
        Route::post('/store', 'PrepareDeliveryController@store');
        Route::get('/detail','PrepareDeliveryController@detail');
        Route::get('/{id}/edit', 'PrepareDeliveryController@edit');
        Route::post('{id}/update', 'PrepareDeliveryController@update');
        Route::post('/{id}/confirm', 'PrepareDeliveryController@confirmDelivery');
        Route::post('/{id}/approve', 'PrepareDeliveryController@approveDelivery');
        Route::post('/{id}/cancel', 'PrepareDeliveryController@cancelDelivery');
        Route::delete('/{id}', 'PrepareDeliveryController@destroy');
        Route::get('/list', 'PrepareDeliveryController@list');

        Route::prefix('issue')->group(function () {
            Route::get('/{delivery_id}', 'IssueController@create');
        });
    });

    Route::prefix('notifications')->group(function () {
        Route::get('', 'NotificationController@index');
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
    Route::resource('/notes', 'NotesController')->middleware('userpermission:8');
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
    Route::resource('/cancel-reason', 'ReasonController')->middleware('userpermission:3');

    Route::group(['prefix' => 'users'], function () {
        Route::get('/', 'UsersController@index')->middleware('permission:user-read')->name('users.index');
        Route::post('/', 'UsersController@store')->middleware('permission:user-create')->name('users.store');
        Route::get('/create', 'UsersController@create')->middleware('permission:user-create')->name('users.create');
        Route::patch('/{user}', 'UsersController@update')->middleware('permission:user-update')->name('users.update');
        Route::delete('/{user}', 'UsersController@destroy')->middleware('permission:user-delete')->name('users.destroy');
        Route::get('/{user}/edit', 'UsersController@edit')->middleware('permission:user-update')->name('users.edit');
    });

    Route::group(['prefix' => 'maintenance'], function () {
        Route::get('/', 'MaintenanceController@index');
        Route::post('/', 'MaintenanceController@store');
        Route::get('/create', 'MaintenanceController@create');
        Route::patch('/{id}', 'MaintenanceController@update');
        Route::delete('/{id}', 'MaintenanceController@destroy');
        Route::get('/{user}/edit', 'MaintenanceController@edit');
    });

    Route::group(['prefix' => 'maintenance_type'], function () {
        Route::get('/', 'MaintenanceTypeController@index');
        Route::get('/create','MaintenanceTypeController@create');
        Route::post('/', 'MaintenanceTypeController@store');
        Route::post('/update', 'MaintenanceTypeController@update');
        Route::delete('/{id}', 'MaintenanceTypeController@destroy');
        Route::get('/{id}/edit', 'MaintenanceTypeController@edit');
    });

    Route::group(['prefix' => 'station_type'], function () {
        Route::get('/', 'StationTypeController@index');
        Route::get('/create','StationTypeController@create');
        Route::post('/', 'StationTypeController@store');
        Route::post('/update', 'StationTypeController@update');
        Route::delete('/{id}', 'StationTypeController@destroy');
        Route::get('/{id}/edit', 'StationTypeController@edit');
    });

    Route::group(['prefix' => 'maintenance_vendor'], function () {
        Route::post('/', 'MaintenanceVendorController@store');
        Route::patch('/{id}', 'MaintenanceVendorController@update');
        Route::delete('/{id}', 'MaintenanceVendorController@destroy');
    });
});
