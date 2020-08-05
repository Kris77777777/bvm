<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnStatusToVehicleInspectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicle_inspections', function (Blueprint $table) {
            $table->string('status')->nullable();
        });

        Schema::table('daily_inspections', function (Blueprint $table) {
            $table->string('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicle_inspections', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('daily_inspections', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
