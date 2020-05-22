<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlertColumnRequestByAndAddColumnsToMaintenances extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            if(Schema::hasColumn('maintenances', 'request_by')) {
                $table->dropColumn('request_by');
            }
            $table->unsignedBigInteger('created_by')->nullable();
            $table->date('expect_completed_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn('created_by', 'expect_completed_date');
        });
    }
}
