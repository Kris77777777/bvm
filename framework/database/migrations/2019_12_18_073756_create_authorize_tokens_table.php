<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuthorizeTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('authorize_tokens', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('token');
            $table->string('device_id')->nullable();
            $table->text('device_info')->nullable();
            $table->string('device_name')->nullable();
            $table->string('device_os');
            $table->datetime('expired_date');
            $table->text('push_token')->nullable();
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
        Schema::dropIfExists('authorize_tokens');
    }
}
