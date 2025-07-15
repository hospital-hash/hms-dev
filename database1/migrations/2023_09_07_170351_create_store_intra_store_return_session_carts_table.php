<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreIntraStoreReturnSessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_intra_store_return_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',30)->nullable();
            $table->string('department_id',30)->nullable();
            $table->string('department_name',50)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_code',20)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit_id',20)->nullable();
            $table->string('item_unit_name',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('model_no',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',20)->nullable();
            $table->string('total_quantity',20)->nullable();
            $table->string('ptr_amt',20)->nullable();
            $table->string('mrp_amt',20)->nullable();
            $table->string('tax_id',20)->nullable();
            $table->string('tax_amt',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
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
        Schema::dropIfExists('store_intra_store_return_session_carts');
    }
}
