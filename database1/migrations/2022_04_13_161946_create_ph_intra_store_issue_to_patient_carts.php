<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreIssueToPatientCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_issue_to_patient_carts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('order_id',30)->nullable();
            $table->string('store_id',30)->nullable();
            $table->string('store_name',30)->nullable();
            $table->string('ip_id',30)->nullable();
            $table->string('uh_id',30)->nullable();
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
            $table->string('item_category',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('batch_id',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('item_mrp',20)->nullable();
            $table->string('item_ptr',20)->nullable();
            $table->string('pack_quantity',20)->nullable();
            $table->string('loose_quantity',20)->nullable();
            $table->string('item_sgst',20)->nullable();
            $table->string('item_cgst',20)->nullable();
            $table->string('sale_tax_amt',20)->nullable();
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->string('discount_type_amt',20)->default(0);
            $table->string('discount_amount',20)->nullable();
            $table->string('sale_item_amount',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 issue to patient, 0 return, 2 delete');
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('timestamp',20)->nullable();
            $table->string('return_receipt_no',20)->nullable();
            $table->string('return_order_id',20)->nullable();
            $table->string('return_loose_quantity',20)->nullable();
            $table->string('return_tax_amt',20)->nullable();
            $table->string('return_amount',20)->nullable();
            $table->string('return_by_id',20)->nullable();
            $table->string('return_by_name',20)->nullable();
            $table->string('return_timestamp',20)->nullable();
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
        Schema::dropIfExists('ph_intra_store_issue_to_patient_carts');
    }
}
