<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAreaWithPinCodes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('area_with_pin_codes', function (Blueprint $table) {
            $table->id();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('area_name')->nullable();
            $table->integer('pin_code')->nullable();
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
        Schema::dropIfExists('area_with_pin_codes');
    }
}
