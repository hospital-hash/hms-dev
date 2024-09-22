<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDepartmentStockAnalysesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_department_stock_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('item_id',20)->nullable();
            $table->string('item_code',20)->nullable();
            $table->string('item_name',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',20)->nullable();
            $table->string('opening_balance',20)->nullable();
            $table->string('purchase_receive',20)->nullable();
            $table->string('purchase_return',20)->nullable();
            $table->string('issue_item',20)->nullable();
            $table->string('issue_return',100)->nullable();
            $table->string('closing_balance',100)->nullable();
            $table->string('total',100)->nullable();
            $table->string('today_item_stock',100)->nullable();
            $table->string('time_stamps',20)->default(time());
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
        Schema::dropIfExists('store_department_stock_analyses');
    }
}
