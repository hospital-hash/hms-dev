<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhGrnPurchaseSessionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_grn_purchase_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('cart_session_id',30)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_unit',20)->nullable();
            $table->string('item_category',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('item_mrp',20)->nullable();
            $table->string('item_sale_rs',20)->nullable();
            $table->string('item_grn_qty',20)->nullable();
            $table->string('item_fr_qty',20)->nullable();
            $table->string('item_ptr',20)->nullable();
            $table->string('discount_percent',20)->nullable();
            $table->string('discount_amount',20)->nullable();
            $table->string('item_sgst',20)->nullable();
            $table->string('item_cgst',20)->nullable();
            $table->string('item_igst',20)->nullable();
            $table->string('item_base',20)->nullable();
            $table->string('item_tax_amt',20)->nullable();
            $table->string('item_amount',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
            $table->string('timestamp',20)->nullable();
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
        Schema::dropIfExists('ph_grn_purchase_session_carts');
    }
}
