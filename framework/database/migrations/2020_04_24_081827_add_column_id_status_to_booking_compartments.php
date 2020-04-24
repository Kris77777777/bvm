<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnIdStatusToBookingCompartments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking_compartments', function (Blueprint $table) {
            $table->bigIncrements('id')->first();
            $table->string('status')->default('pending')->after('id');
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
            $table->dropColumn('id', 'status');
        });
    }
}
