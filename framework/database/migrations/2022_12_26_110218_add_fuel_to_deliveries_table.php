<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFuelToDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deliveries', function (Blueprint $table) {
            if (!Schema::hasColumn('deliveries', 'fuel_for_pumping'))
            {
                $table->integer('fuel_for_pumping')->default(0)->after('additional_fuel_for_mission');
            }
            if (!Schema::hasColumn('deliveries', 'fuel_for_in_city'))
            {
                $table->integer('fuel_for_in_city')->default(0)->after('additional_fuel_for_mission');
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
        Schema::table('deliveries', function (Blueprint $table) {
            if (Schema::hasColumn('deliveries', 'fuel_for_pumping'))
            {
                $table->dropColumn('fuel_for_pumping');
            }
            if (Schema::hasColumn('deliveries', 'fuel_for_in_city'))
            {
                $table->dropColumn('fuel_for_in_city');
            }
        });
    }
}
