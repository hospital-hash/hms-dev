<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhSaleDiscountApprovals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_sale_discount_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('sale_id',50)->nullable();
            $table->string('receipt_no',50)->nullable();
            $table->string('approve_by_id',50)->nullable();
            $table->string('approve_by_name',50)->nullable();
            $table->string('approve_status',50)->nullable();
            $table->string('net_amount',50)->nullable();
            $table->string('discount_amt',50)->nullable();
            $table->string('after_discount_amt',50)->nullable();
            $table->Text('remarks')->nullable();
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
        Schema::dropIfExists('ph_sale_discount_approvals');
    }
}
