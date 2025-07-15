<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreGrnDepartmentBatchTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_grn_department_batch_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_by',100)->nullable();
            $table->string('transaction_id',30)->nullable();
            $table->text('reason')->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_code',30)->nullable();
            $table->string('item_name',50)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',40)->nullable();
            $table->string('item_unit_id',20)->nullable();
            $table->string('item_unit_name',20)->nullable();
            $table->string('batch_no',50)->nullable();
            $table->string('model_no',50)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',50)->nullable();
            $table->string('transaction_type',20)->nullable();
            $table->string('credit_quantity',20)->nullable();
            $table->string('debit_quantity',20)->nullable();
            $table->string('balance_quantity',30)->nullable();
            $table->string('ptr_amt',50)->nullable();
            $table->string('mrp_amt',50)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('center_code',20)->nullable();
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
        Schema::dropIfExists('store_grn_department_batch_transactions');
    }
}
