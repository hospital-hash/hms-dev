<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStorePurchaseRequisitionSessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_purchase_requisition_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('stock_qty',100)->nullable();
            $table->string('dep_req_qty',100)->nullable();
            $table->string('request_qty',100)->nullable();
            $table->text('request_reason')->nullable();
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
        Schema::dropIfExists('store_purchase_requisition_session_carts');
    }
}
