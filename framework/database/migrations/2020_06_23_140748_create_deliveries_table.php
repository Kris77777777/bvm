<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('second_driver_id')->nullable();
            $table->unsignedBigInteger('direction_id')->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('expect_return_date')->nullable();
            $table->date('expect_complete_delivery_date')->nullable();
            $table->char('status', 15)->default('preparation');
            $table->text('description')->nullable();
            $table->decimal('second_driver_mission_allowance', 10, 2)->default(0);
            $table->integer('fuel_for_mission')->default(0);
            $table->integer('additional_fuel_for_mission')->default(0);
            $table->integer('product_id')->nullable();
            $table->decimal('mission_allowance', 10, 2)->default(0);
            $table->decimal('additional_mission_allowance', 10, 2)->default(0);
            $table->integer('trip_order')->default(1);
            $table->string('seal_number')->nullable();
            $table->string('delivery_note')->nullable();
            $table->string('custom_delivery_note')->nullable();
            $table->decimal('max_delivery_distance')->default(0); //km
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deliveries');
    }
}
