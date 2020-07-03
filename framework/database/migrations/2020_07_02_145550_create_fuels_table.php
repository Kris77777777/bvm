<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fuels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('checked_by')->nullable();
            $table->unsignedInteger('vehicle_id')->nullable();
            $table->unsignedInteger('delivery_id')->nullable();
            $table->string('fuel_for_mission')->nullable();
            $table->string('extra_mission_allowance')->nullable();
            $table->string('request_extra_fuel_mission')->nullable();
            $table->boolean('underground_tank')->nullable();
            $table->string('noted')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fuels');
    }
}
