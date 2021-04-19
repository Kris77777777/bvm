<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('station_type_id');
            $table->integer('premise_type_id')->nullable();
            $table->integer('route_id');
            $table->integer('customer_id');
            $table->integer('location_id');
            $table->string('location_code');
            $table->string('name');
            $table->integer('maximum_do_storage')->nullable();
            $table->char('do_storage_type', 15);
            $table->integer('maximum_ea92_storage')->nullable();
            $table->char('ea92_storage_type', 15);
            $table->integer('maximum_ea95_storage')->nullable();
            $table->char('ea95_storage_type', 15);
            $table->integer('distance');
            $table->string('station_contact_number');
            $table->decimal('mission_allowance', 8, 2);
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
        Schema::dropIfExists('stations');
    }
}
