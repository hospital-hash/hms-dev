<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreReleasePosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_release_pos', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('qr_code',30)->nullable();
            $table->string('control_no',30)->nullable();
            $table->string('po_no',100)->nullable();
            $table->string('vendor_code',20)->nullable();
            $table->string('vendor_name',100)->nullable();
            $table->string('name',100)->nullable();
            $table->string('number',20)->nullable();
            $table->string('email',20)->nullable();
            $table->string('extra_amt',20)->nullable();
            $table->string('net_ptr_amount',20)->nullable();
            $table->string('net_mrp_amount',20)->nullable();
            $table->string('paid_amount',100)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',20)->nullable();
            $table->string('cheque_date',20)->nullable();
            $table->string('check_number',20)->nullable();
            $table->string('online_payment_type_id',20)->nullable();
            $table->string('online_card_number',20)->nullable();
            $table->string('online_bank_id',20)->nullable();
            $table->string('online_reference_no',20)->nullable();
            $table->string('delivery_date',100)->nullable();
            $table->string('ref_quotation',100)->nullable();
            $table->string('delivery_period',100)->nullable();
            $table->string('delivery_session',100)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('status',10)->default(0)->comment('0 release po , 1 grn');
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
        Schema::dropIfExists('store_release_pos');
    }
}
