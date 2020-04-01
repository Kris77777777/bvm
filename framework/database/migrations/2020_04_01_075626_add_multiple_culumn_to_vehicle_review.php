<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMultipleCulumnToVehicleReview extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicle_review', function (Blueprint $table) {
            $table->text('road_system')->nullable();
            $table->text('card')->nullable();
            $table->text('business_clearing')->nullable();
            $table->text('import_system')->nullable();
            $table->text('shipping_permit')->nullable();
            $table->text('water_tank')->nullable();
            $table->text('engine_oil')->nullable();
            $table->text('fuel_pump_system')->nullable();
            $table->text('engine_oil_drainage_system')->nullable();
            $table->text('engine_air_duct_system')->nullable();
            $table->text('dynamo')->nullable();
            $table->text('sewing')->nullable();
            $table->text('the_burner_had_problems')->nullable();
            $table->text('air')->nullable();
            $table->text('gearbox')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicle_review', function (Blueprint $table) {
            //
        });
    }
}
