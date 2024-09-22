<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhItemMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_item_masters', function (Blueprint $table) {
            $table->id();
            $table->string('ph_item_type_id',20)->nullable();
            $table->string('ph_item_type_name',100)->nullable();
            $table->string('item_code',100)->nullable()->unique();
            $table->string('name',200)->nullable();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('hns_code',100)->nullable();
            $table->string('unit',100)->nullable();
            $table->string('sgst',100)->nullable();
            $table->string('cgst',100)->nullable();
            $table->string('igst',100)->nullable();
            $table->string('ph_generic_id',100)->nullable();
            $table->string('ph_generic_name',100)->nullable();
            $table->string('ph_generic_strength',100)->nullable();
            $table->string('re_order_level_1',100)->nullable();
            $table->string('re_order_level_2',100)->nullable();
            $table->string('re_order_level_3',100)->nullable();
            $table->string('ph_packaging_id',100)->nullable();
            $table->string('ph_packaging_name',100)->nullable();
            $table->string('ph_category_id',100)->nullable();
            $table->string('ph_category_name',100)->nullable();
            $table->string('ph_schdule_drug_id',100)->nullable();
            $table->string('ph_schdule_drug_name',100)->nullable();
            $table->string('intra_store_id',100)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->string('ven_id',100)->nullable();
            $table->string('ven_name',100)->nullable();
            $table->string('drug_type_id',100)->nullable();
            $table->string('drug_type_name',100)->nullable();
            $table->string('discount_type_id',100)->nullable();
            $table->string('discount_type_name',100)->nullable();
            $table->string('permision',100)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive');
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
        Schema::dropIfExists('ph_item_masters');
    }
}
