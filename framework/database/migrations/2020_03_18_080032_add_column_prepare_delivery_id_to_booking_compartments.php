<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnPrepareDeliveryIdToBookingCompartments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking_compartments', function (Blueprint $table) {
            $table->unsignedBigInteger('prepare_delivery_id')->nullable();
            $table->unsignedBigInteger('prepare_delivery_compartment_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booking_compartments', function (Blueprint $table) {
            $table->dropColumn('prepare_delivery_id');
        });
    }
}
