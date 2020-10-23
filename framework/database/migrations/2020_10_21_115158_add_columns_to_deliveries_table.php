<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dateTime('expected_completed_delivery_date')->nullable();
            $table->string('seal_number');
            $table->string('warehouse_export_card');
            $table->unsignedBigInteger('second_driver')->nullable();
            $table->string('customs_card');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropColumn('expected_completed_delivery_date');
            $table->dropColumn('seal_number');
            $table->dropColumn('warehouse_export_card');
            $table->dropColumn('second_driver');
            $table->dropColumn('customs_card');
        });
    }
}
