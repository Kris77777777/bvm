<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsCurrentStockToProductInventoryTrackings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_inventory_trackings', function (Blueprint $table) {
            $table->decimal('actual_stock', 10, 2)->nullable()->default(0)->after('qty');
            $table->decimal('physical_stock', 10, 2)->nullable()->default(0)->after('qty');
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
            $table->dropColumn('actual_stock', 'physical_stock');
        });
    }
}
