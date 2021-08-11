<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingTable extends Migration {

	public function up() {
		Schema::create('bookings', function (Blueprint $table) {
			$table->increments('id');
			$table->integer('customer_id')->nullable();
			$table->integer('vehicle_id')->nullable();
			$table->char('status', 10)->default('pending');
			$table->string('phone_number')->nullable();
			$table->date('booking_date')->nullable();
			$table->date('expect_delivery_date')->nullable();
			$table->text('note')->nullable();
			$table->dateTime('cancelled_date')->nullable();
			$table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
			$table->timestamps();
			$table->softDeletes();

		});
	}

	public function down() {
		Schema::dropIfExists("bookings");
	}
}
