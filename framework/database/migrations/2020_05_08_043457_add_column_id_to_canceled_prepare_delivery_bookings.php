<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnIdToCanceledPrepareDeliveryBookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('canceled_prepare_delivery_bookings', function (Blueprint $table) {
            if(!Schema::hasColumn('canceled_prepare_delivery_bookings', 'id')) {
                $table->bigIncrements('id')->first();
            }
            if(!Schema::hasColumn('canceled_prepare_delivery_bookings', 'status')) {
                $table->string('status')->default('pending')->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
