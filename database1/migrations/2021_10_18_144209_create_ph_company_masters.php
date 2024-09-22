<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhCompanyMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_company_masters', function (Blueprint $table) {
            $table->id();
            $table->string('company_code',20)->nullable()->unique();
            $table->string('company_name',200)->nullable();
            $table->string('contact_number',200)->nullable();
            $table->string('address',200)->nullable();
            $table->string('country',200)->nullable();
            $table->string('state',200)->nullable();
            $table->string('city',200)->nullable();
            $table->string('area',200)->nullable();
            $table->string('pin_code',10)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive');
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
        Schema::dropIfExists('ph_company_masters');
    }
}
