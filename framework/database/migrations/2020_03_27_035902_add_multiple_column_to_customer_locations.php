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
            $table->string('location_code');
            $table->string('client_no');
            $table->integer('number_of_location');
            $table->string('client_no_shortcut');
            $table->unsignedBigInteger('station_id');
            $table->unsignedBigInteger('province_id');
            $table->integer('delivery_location_no');
            $table->string('sub_client');
            $table->integer('street_no');
            $table->integer('km');
            $table->integer('contact_no');
            $table->string('nature_of_truck_delivery');
            $table->string('address');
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
