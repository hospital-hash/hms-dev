<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreUnitConverterMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_unit_converter_masters', function (Blueprint $table) {
            $table->id();
            $table->string('store_unit_id',20)->nullable();
            $table->string('store_unit_name',20)->nullable();
            $table->string('store_convert_unit_id',20)->nullable();
            $table->string('store_convert_unit_name',20)->nullable();
            $table->string('value',20)->nullable();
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
        Schema::dropIfExists('store_unit_converter_masters');
    }
}
