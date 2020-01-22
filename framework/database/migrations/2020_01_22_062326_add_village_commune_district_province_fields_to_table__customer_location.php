<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVillageCommuneDistrictProvinceFieldsToTableCustomerLocation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_locations', function (Blueprint $table) {
            $table->string('village',50)->after('longitude');
            $table->string('commune',50);
            $table->string('district',50);
            $table->dropColumn('address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('CustomerLocation', function (Blueprint $table) {
            $table->dropColumn('village','commune','district');
        });
    }
}
