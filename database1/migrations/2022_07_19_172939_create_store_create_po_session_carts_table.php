<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreCreatePoSessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_create_po_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',100)->nullable();
            $table->string('request_cart_id',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('unit_id',100)->nullable();
            $table->string('unit_name',100)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('model_no',100)->nullable();
            $table->text('descripion')->nullable();
            $table->string('require_qty',100)->nullable();
            $table->string('ptr_price',100)->nullable();
            $table->string('mrp_price',100)->nullable();
            $table->string('tax_on_ptr',100)->nullable();
            $table->string('tax_on_mrp',100)->nullable();
            $table->string('ptr_discount_type',100)->nullable();
            $table->string('ptr_discount_type_amt',100)->nullable();
            $table->string('tax_on_discount',100)->nullable();
            $table->string('gst_tax_percent',100)->nullable();
            $table->string('discount_amt',100)->nullable();
            $table->string('ptr_total_amt',100)->nullable();
            $table->string('ptr_tax_amt',100)->nullable();
            $table->string('ptr_net_amt',100)->nullable();
            $table->string('mrp_total_amt',100)->nullable();
            $table->string('mrp_tax_amt',100)->nullable();
            $table->string('mrp_net_amt',100)->nullable();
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
        Schema::dropIfExists('store_create_po_session_carts');
    }
}
