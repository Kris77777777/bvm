<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('customer_type', 255);
            $table->string('customer_no', 255)->nullable();
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('id_image')->nullable();
            $table->date('id_issued_date')->nullable();
            $table->date('id_expiry_date')->nullable();
            $table->decimal('credit_term')->default(0);
            $table->decimal('credit_limit')->default(0);
            $table->decimal('contract_number')->nullable();
            $table->date('contract_expriy_date')->nullable();
            $table->text('billing_address')->nullable();
            $table->integer('province_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('commune_id')->nullable();
            $table->integer('village_id')->nullable();
            $table->string('phone_number')->nullable();
            $table->integer('customer_category_id')->nullable();
            $table->string('id_number')->nullable();
            $table->char('id_type')->nullable();
            $table->char('gender')->nullable();
            $table->string('st_house_number')->nullable();
            $table->date('represent_legal_id_date')->nullable();
            $table->date('represent_legal_id_expiry_date')->nullable();
            $table->string('represent_legal_id_number')->nullable();
            $table->char('represent_legal_id_type')->nullable();
            $table->string('representative_full_name')->nullable();
            $table->string('patent_number')->nullable();
            $table->string('registration_number')->nullable();
            $table->bigInteger('wholesaler_id')->nullable();
            $table->string('wholesaler_name')->nullable();
            $table->string('customer_location_code')->nullable();
            $table->string('customer_reference')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_approve')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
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
        Schema::dropIfExists('customers');
    }
}
