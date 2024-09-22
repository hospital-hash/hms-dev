<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreIndentCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_indent_carts', function (Blueprint $table) {
            $table->id();
            $table->string('request_no',100)->nullable();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit_id',100)->nullable();
            $table->string('item_unit_name',100)->nullable();
            $table->string('batch_id',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('total_quantity',100)->nullable();
            $table->string('request_qty',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            
            $table->string('status',10)->default(0)->comment('0 pending, 1 Approved, 2 delete, 3 issue, 4 receive');
            $table->string('time_stamps',20)->default(time());
            $table->string('approve_qty',100)->nullable();
            $table->string('approve_by_id',100)->nullable();
            $table->string('approve_by_name',100)->nullable();
            $table->text('approve_remarks')->nullable();
            $table->string('approve_time_stamps',100)->nullable();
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
        Schema::dropIfExists('store_indent_carts');
    }
}
