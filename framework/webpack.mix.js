const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/assets/js/app.js', 'dist/js')
    .js('resources/assets/js/axios.js', 'dist/js')

    //Roles
    .js('resources/assets/js/roles/create.js','dist/js/roles')
    .js('resources/assets/js/roles/edit.js','dist/js/roles')

    //Maintenance
    .js('resources/assets/js/maintenance/edit.js','dist/js/maintenance')
    .js('resources/assets/js/maintenance/create.js','dist/js/maintenance')
    .js('resources/assets/js/maintenance/index.js','dist/js/maintenance')

    //Driver
    .js('resources/assets/js/driver/create.js', 'dist/js/driver')
    .js('resources/assets/js/driver/edit.js', 'dist/js/driver')
    .js('resources/assets/js/product/create.js','dist/js/product')
    .js('resources/assets/js/booking/create.js','dist/js/booking')
    .js('resources/assets/js/booking/edit.js','dist/js/booking')
    .js('resources/assets/js/booking/index.js','dist/js/booking')
    .js('resources/assets/js/customer_location/create.js','dist/js/customer_location')
    .js('resources/assets/js/customer_location/edit.js','dist/js/customer_location')
    //Delivery
    .js('resources/assets/js/delivery/create','dist/js/delivery')
    .js('resources/assets/js/delivery/edit','dist/js/delivery')

    .js('resources/assets/js/vehicle/create','dist/js/vehicle')
    .js('resources/assets/js/vehicle/edit','dist/js/vehicle')
    .js('resources/assets/js/vehicle/compartment','dist/js/vehicle')
    .js('resources/assets/js/vehicle/edit_compartment','dist/js/vehicle')

    .js('resources/assets/js/fuel/create','dist/js/fuel')
    .js('resources/assets/js/fuel/edit','dist/js/fuel')

    // Customer
    .js('resources/assets/js/customer/create','dist/js/customer')
    .js('resources/assets/js/customer/edit','dist/js/customer')

    // Inspection
    .js('resources/assets/js/inspection/create','dist/js/inspection')
    .js('resources/assets/js/inspection/edit','dist/js/inspection')
    .js('resources/assets/js/inspection/index','dist/js/inspection')

    // Product
    .js('resources/assets/js/product/create','dist/js/product')
    .js('resources/assets/js/product/edit','dist/js/product')
    .js('resources/assets/js/product/stock','dist/js/product')

    // Location
    .js('resources/assets/js/location/create','dist/js/location')
    .js('resources/assets/js/location/edit','dist/js/location')

    // Station Type
    .js('resources/assets/js/station_type/create','dist/js/station_type')
    .js('resources/assets/js/station_type/edit','dist/js/station_type')

    // Station
    .js('resources/assets/js/station/create','dist/js/station')
    .js('resources/assets/js/station/edit','dist/js/station')

    // Direction
    .js('resources/assets/js/direction/create','dist/js/direction')
    .js('resources/assets/js/direction/edit','dist/js/direction')

    // Inspection Question Group
    .js('resources/assets/js/inspection_question_group/create','dist/js/inspection_question_group')
    .js('resources/assets/js/inspection_question_group/edit','dist/js/inspection_question_group')

    // Inspection Question
    .js('resources/assets/js/inspection_question/create','dist/js/inspection_question')
    .js('resources/assets/js/inspection_question/edit','dist/js/inspection_question')

    //Form
    .js('resources/assets/js/form/form.js','dist/js/form')

    // Trip Issue
    .js('resources/assets/js/trip_issue/create','dist/js/trip_issue')
    .js('resources/assets/js/trip_issue/edit','dist/js/trip_issue')

    //Vendor
    .js('resources/assets/js/vendors/create','dist/js/vendors')
    .js('resources/assets/js/vendors/edit','dist/js/vendors')

    //Driver log
    .js('resources/assets/js/driver_log/index','dist/js/driver_log')

    //Setting
    .js('resources/assets/js/setting/general','dist/js/setting')

    // Repair Issue
    .js('resources/assets/js/repair_issue/create','dist/js/repair_issue')
    .js('resources/assets/js/repair_issue/edit','dist/js/repair_issue')

    //Dashboard
    .js('resources/assets/js/dashboard/index','dist/js/dashboard')

    // User
    .js('resources/assets/js/user/create','dist/js/user')
    .js('resources/assets/js/user/edit','dist/js/user')

    //Report
    .js('resources/assets/js/report/delivery','dist/js/report')
    .js('resources/assets/js/report/multi_period','dist/js/report')
    .js('resources/assets/js/report/single_period','dist/js/report')
    .js('resources/assets/js/report/role','dist/js/report')

    //CSS
    .sass('resources/assets/sass/app.scss', 'dist/css').version();
