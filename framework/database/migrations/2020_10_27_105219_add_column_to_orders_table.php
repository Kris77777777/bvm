<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dateTime('start_date')->nullable();
            $table->dateTime('approaching_date')->nullable();
            $table->dateTime('arrive_date')->nullable();
            $table->dateTime('discharge_date')->nullable();
            $table->dateTime('finish_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('start_date');
            $table->dropColumn('approaching_date');
            $table->dropColumn('arrive_date');
            $table->dropColumn('discharge_date');
            $table->dropColumn('finish_date');
        });
    }
}
