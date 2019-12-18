<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomerLoginAccessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_login_accesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('authorized_token');
            $table->text('access_token');
            $table->datetime('expired_date');
            $table->integer('customer_id');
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
        Schema::dropIfExists('customer_login_accesses');
    }
}
