<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDriverLoginAccessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('driver_login_accesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('authorized_token');
            $table->text('access_token');
            $table->datetime('expired_date');
            $table->integer('driver_id');
            $table->datetime('log_date');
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
        Schema::dropIfExists('driver_login_accesses');
    }
}
