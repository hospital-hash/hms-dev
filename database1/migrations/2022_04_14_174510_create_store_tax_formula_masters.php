<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreTaxFormulaMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_tax_formula_masters', function (Blueprint $table) {
            $table->id();
            $table->string('tax_type_id',20)->nullable();
            $table->string('tax_type_name',50)->nullable();
            $table->string('apply_tax_id',20)->nullable();
            $table->string('apply_tax_name',50)->nullable();
            $table->string('operation',20)->nullable();
            $table->string('value',100)->nullable();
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
        Schema::dropIfExists('store_tax_formula_masters');
    }
}
