<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMultipleColumnToCustomerLocations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_locations', function (Blueprint $table) {
            $table->integer('location_code');
            $table->integer('client_no');
            $table->integer('number_of_location');
            $table->integer('client_no_shortcut');
            $table->integer('station_code');
            $table->integer('province_code');
            $table->integer('delivery_location_no');
            $table->string('sub_client');
            $table->integer('street_no');
            $table->integer('km');
            $table->integer('contact_no');
            $table->string('nature_of_truck_delivery');
            $table->integer('address');
            $table->string('logo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_locations', function (Blueprint $table) {
            $table->dropColumn('location_code');
            $table->dropColumn('client_no');
            $table->dropColumn('number_of_location');
            $table->dropColumn('client_no_shortcut');
            $table->dropColumn('station_code');
            $table->dropColumn('province_code');
            $table->dropColumn('delivery_location_no');
            $table->dropColumn('sub_client');
            $table->dropColumn('street_no');
            $table->dropColumn('km');
            $table->dropColumn('contact_no');
            $table->dropColumn('nature_of_truck_delivery');
            $table->dropColumn('address');
            $table->dropColumn('logo');
        });
    }
}
