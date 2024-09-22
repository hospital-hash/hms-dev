<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhGrnReturns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_grn_returns', function (Blueprint $table) {
            $table->id();
            $table->string('purhase_receipt_no',50)->nullable();
            $table->string('return_receipt_no',50)->nullable();
            $table->string('qr_code',50)->nullable();
            $table->string('add_date',20)->nullable();
            $table->string('vendor_id',50)->nullable();
            $table->string('party_to_return_id',50)->nullable();
            $table->string('base_price',50)->nullable();
            $table->string('discount_amt',50)->nullable();
            $table->string('tax_amt',50)->nullable();
            $table->string('round_of',50)->nullable();
            $table->string('payable_amount',50)->nullable();
            $table->string('remarks',50)->nullable();
            $table->string('user_id',200)->nullable();
            $table->string('user_name',200)->nullable();
            $table->string('status',10)->default(1)->comment('1 purchase, 0 return, 2 delete');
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
        Schema::dropIfExists('ph_grn_returns');
    }
}
