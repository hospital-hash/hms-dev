<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreReceiveCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_receive_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receive_no',30)->nullable();
            $table->string('issue_no',30)->nullable();
            $table->string('order_id',30)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_type_id',100)->nullable();
            $table->string('item_type_name',100)->nullable();
            $table->string('hsn_code',100)->nullable();
            $table->string('ph_schdule_drug_id',100)->nullable();
            $table->string('ph_schdule_drug_name',100)->nullable();
            $table->string('ph_packaging_id',100)->nullable();
            $table->string('ph_packaging_name',100)->nullable();
            $table->string('item_unit',20)->nullable();
            $table->string('intra_store_id',20)->nullable();
            $table->string('intra_store_name',20)->nullable();
            $table->string('item_category',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('batch_id',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('ptr',20)->nullable();
            $table->string('mrp',20)->nullable();
            $table->string('scheme_type',30)->nullable();
            $table->string('scheme_type_amt',30)->nullable();
            $table->string('dept_loose',20)->nullable();
            $table->string('system_loose',20)->nullable();
            $table->string('req_loose',20)->nullable();
            $table->string('req_strip',20)->nullable();
            $table->string('pack_qty',20)->nullable();
            $table->string('loose',20)->nullable();
            $table->string('pending_strip',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approved, 0 pending, 2 reject');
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
        Schema::dropIfExists('ph_intra_store_receive_carts');
    }
}
