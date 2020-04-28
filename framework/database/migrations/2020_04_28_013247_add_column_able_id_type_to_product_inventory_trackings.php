<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnAbleIdTypeToProductInventoryTrackings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_inventory_trackings', function (Blueprint $table) {
            $table->string('able_type')->nullable()->after('created_by');
            $table->unsignedBigInteger('able_id')->nullable()->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_inventory_trackings', function (Blueprint $table) {
            $table->dropColumn('able_id', 'able_type');
        });
    }
}
