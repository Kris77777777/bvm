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
            $table->string('district')->nullable()->after('longitude');
            $table->string('commune')->nullable()->after('longitude');
            $table->string('village')->nullable()->after('longitude');
            $table->string('home_number')->nullable()->after('province');
            if(Schema::hasColumn('customer_locations', 'address')) {
                $table->dropColumn('address');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_locations', function (Blueprint $table) {
            $table->dropColumn('village'. 'commune', 'district', 'home_number');
        });
    }
}
