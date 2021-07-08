<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriverLogsTable extends Migration {
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up() {
		Schema::create('driver_logs', function (Blueprint $table) {
			$table->increments('id');
			$table->integer('driver_id');
			$table->integer('vehicle_id')->nullable();
			$table->integer('from_type_id');
			$table->string('from_type');
			$table->text('description')->nullable();
			$table->timestamp('date')->nullable();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::dropIfExists('driver_logs');
	}
}
