<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNullableForColumnToCustomerLocation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_locations', function (Blueprint $table) {
            $table->string('location_code')->nullable()->change();
            $table->string('client_no')->nullable()->change();
            $table->integer('number_of_location')->nullable()->change();
            $table->string('client_no_shortcut')->nullable()->change();
            $table->unsignedBigInteger('station_id')->nullable()->change();
            $table->unsignedBigInteger('province_id')->nullable()->change();
            $table->integer('delivery_location_no')->nullable()->change();
            $table->string('sub_client')->nullable()->change();
            $table->integer('street_no')->nullable()->change();
            $table->integer('km')->nullable()->change();
            $table->integer('contact_no')->nullable()->change();
            $table->string('nature_of_truck_delivery')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->string('logo')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_location', function (Blueprint $table) {
            //
        });
    }
}
