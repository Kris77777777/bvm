<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleInspectionQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_inspection_questions', function (Blueprint $table) {
            $table->unsignedInteger('vehicle_inspection_id');
            $table->integer('inspection_question_group_id');
            $table->unsignedInteger('inspection_question_id');
            $table->char('answer', 10)->nullable();
            $table->text('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicle_inspection_questions');
    }
}
