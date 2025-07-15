<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreCompanyMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_company_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code',50)->nullable();
            $table->string('name',50)->nullable();
            $table->string('contact',20)->nullable();
            $table->longText('address')->nullable();
            $table->string('city_id',20)->nullable();
            $table->string('state_id',20)->nullable();
            $table->string('country_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 inactive, 2 delete');
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('store_company_masters');
    }
}
