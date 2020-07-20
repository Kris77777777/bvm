<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToFuelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fuels', function (Blueprint $table) {
            $table->float('fuel_consumption')->nullable();
            $table->renameColumn('underground_tank', 'pump_required');
            $table->boolean('pump_built_in')->nullable();
            $table->float('pump_consumption')->nullable();
            $table->float('default_mission_allowance')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fuels', function (Blueprint $table) {
            $table->dropColumn('fuel_consumption');
            $table->dropColumn('pump_required');
            $table->dropColumn('pump_built_in');
            $table->dropColumn('pump_consumption');
            $table->dropColumn('default_mission_allowance');
        });
    }
}
