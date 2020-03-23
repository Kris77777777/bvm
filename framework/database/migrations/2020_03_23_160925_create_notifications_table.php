<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists("notifications");
        Schema::dropIfExists("push_notification");
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->longText('title_en')->nullable();
            $table->longText('title_kh')->nullable();
            $table->longText('content_en')->nullable();
            $table->longText('content_kh')->nullable();
            $table->longText('data')->nullable();
            $table->string('type')->nullable();
            $table->integer('type_id')->nullable();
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
        Schema::dropIfExists('notifications');
    }
}
