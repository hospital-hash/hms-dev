<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStorePurchaseRequisitionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_purchase_requisition_carts', function (Blueprint $table) {
            $table->id();
            $table->string('pr_no',100)->nullable();
            $table->string('request_no',100)->nullable();
            $table->string('order_id',100)->nullable();
            $table->string('date',100)->nullable();
            $table->string('intra_store_id',100)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_code',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('stock_qty',100)->nullable();
            $table->string('dep_req_qty',100)->nullable();
            $table->string('request_qty',100)->nullable();
            $table->string('request_reason',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('request_response_id',20)->nullable();
            $table->string('request_response_date',20)->nullable();
            $table->string('request_response_by_id',20)->nullable();
            $table->string('request_response_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('0 pending, 1 approve, 2 reject');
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
        Schema::dropIfExists('store_purchase_requisition_carts');
    }
}
