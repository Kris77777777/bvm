<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('booking_compartments');
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('compartment_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('customer_location_id');
            $table->unsignedBigInteger('delivery_id')->nullable();
            $table->unsignedBigInteger('delivery_compartment_id')->nullable();
            $table->decimal('amount')->nullable();
            $table->unsignedBigInteger('direction_id')->nullable();
            $table->text('note')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('approaching_date')->nullable();
            $table->dateTime('arrive_thirty_km_date')->nullable();
            $table->dateTime('arrive_date')->nullable();
            $table->dateTime('drop_off_date')->nullable();
            $table->dateTime('finish_date')->nullable();
        }); 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
