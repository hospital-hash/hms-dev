<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreIndentReceiveCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_indent_receive_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receive_no',100)->nullable();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('indent_cart_order_id',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_unit_id',100)->nullable();
            $table->string('item_unit_name',100)->nullable();
            $table->string('batch_id',100)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('receive_qty',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(0)->comment('1 receive');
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
        Schema::dropIfExists('store_indent_receive_carts');
    }
}
