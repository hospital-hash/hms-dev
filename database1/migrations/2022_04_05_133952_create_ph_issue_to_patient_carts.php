<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIssueToPatientCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_issue_to_patient_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('order_id',30)->nullable();
            $table->string('bill_date',30)->nullable();
            $table->string('ipid',30)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('patient_name',20)->nullable();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_name',100)->nullable();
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
            $table->string('pack_qty',20)->nullable();
            $table->string('loose_qty',20)->nullable();
            $table->string('cgst',20)->nullable();
            $table->string('sgst',20)->nullable();
            $table->string('tax_amt',20)->nullable();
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
        Schema::dropIfExists('ph_issue_to_patient_carts');
    }
}
