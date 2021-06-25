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
            $table->integer('route_id')->nullable();
            $table->integer('customer_id');
            $table->integer('province_id');
            $table->char('province_code', 10);
            $table->integer('district_id');
            $table->char('district_code', 10);
            $table->integer('commune_id');
            $table->char('commune_code', 10);
            $table->integer('village_id');
            $table->char('village_code', 10);
            $table->string('location_code');
            $table->string('name');
            $table->integer('distance');
            $table->string('station_contact_number');
            $table->decimal('mission_allowance', 8, 2);
            $table->char('status')->default('pending');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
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
        Schema::dropIfExists('stations');
    }
}
