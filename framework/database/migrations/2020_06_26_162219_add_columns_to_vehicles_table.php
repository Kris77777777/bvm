<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->integer('maximum_delivery_distance')->nullable();
            $table->integer('fuel_consumption')->nullable();
            $table->boolean('pump_built_in')->nullable();
            $table->integer('pump_consumption')->nullable();
            $table->integer('fuel_for_mission')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('maximum_delivery_distance');
            $table->dropColumn('fuel_consumption');
            $table->dropColumn('pump_built_in');
            $table->dropColumn('pump_consumption');
            $table->dropColumn('fuel_for_mission');
        });
    }
}
