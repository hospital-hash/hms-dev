<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhGrnReturnSessionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_grn_return_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',50)->nullable();
            $table->string('grn_purchase_id',50)->nullable();
            $table->string('grn_receipt_no',50)->nullable();
            $table->string('grn_exp',50)->nullable();
            $table->string('grn_vendor_id',50)->nullable();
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
        Schema::dropIfExists('ph_grn_return_session_carts');
    }
}
