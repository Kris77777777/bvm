<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStationProductStoragesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('station_product_storages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('station_id');
            $table->integer('product_id');
            $table->integer('maximum_storage')->nullable();
            $table->char('storage_type', 15);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('station_product_storages');
    }
}
