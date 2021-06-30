<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->decimal('price', 10, 2)->default(0);
            $table->bigInteger('qty')->default(0);
            $table->bigInteger('reserved_qty')->default(0);
            $table->bigInteger('booked_qty')->default(0);
            $table->bigInteger('mission_qty')->default(0);
            $table->bigInteger('total_booked_qty')->default(0);
            $table->text('description')->nullable();
            $table->char('status', 15)->default('pending');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('products');
    }
}
