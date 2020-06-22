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
            $table->unsignedBigInteger('prepare_delivery_id')->nullable();
            $table->unsignedBigInteger('prepare_delivery_compartment_id')->nullable();
            $table->decimal('amount')->nullable();
            $table->unsignedBigInteger('direction_id')->nullable();
            $table->text('note')->nullable();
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
