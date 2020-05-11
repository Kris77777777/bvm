<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnNameKhAndNotedKhToTripIsuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trip_issues', function (Blueprint $table) {
            $table->string('name_kh');
            $table->string('noted_kh');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trip_issues', function (Blueprint $table) {
            $table->dropColumn('name_kh');
            $table->dropColumn('noted_kh');
        });
    }
}
