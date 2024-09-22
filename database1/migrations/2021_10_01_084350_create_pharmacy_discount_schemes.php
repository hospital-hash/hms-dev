<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePharmacyDiscountSchemes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pharmacy_discount_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('company_id',10)->nullable();
            $table->string('effective_date',20)->nullable();
            $table->string('end_date',20)->nullable();
            $table->string('pharmacy_type',20)->nullable();
            $table->string('discount_type',20)->nullable();
            $table->string('discount_amt',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('timestamp',20)->nullable();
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
        Schema::dropIfExists('pharmacy_discount_schemes');
    }
}
