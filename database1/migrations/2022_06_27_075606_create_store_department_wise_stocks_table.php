<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDepartmentWiseStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_department_wise_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit_id',100)->nullable();
            $table->string('item_unit_name',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('model_no',100)->nullable();
            $table->string('exp_date',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('total_quantity',100)->nullable();
            $table->string('ptr_amt',100)->nullable();
            $table->string('mrp_amt',100)->nullable();
            $table->string('tax_id',100)->nullable();
            $table->string('tax_amt',100)->nullable();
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
        Schema::dropIfExists('store_department_wise_stocks');
    }
}
