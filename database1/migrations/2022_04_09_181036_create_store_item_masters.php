<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreItemMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code',20)->unique();
            $table->string('qr_code',20)->unique();
            $table->string('item_type_id',20)->nullable();
            $table->string('item_type_name',20)->nullable();
            $table->string('bar_code',20)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('assets',20)->nullable();
            $table->string('re_order_level_one',20)->nullable();
            $table->string('re_order_level_two',20)->nullable();
            $table->string('re_order_level_three',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('hsn',20)->nullable();
            $table->string('item_class',20)->nullable();
            $table->string('average_price',100)->nullable();
            $table->string('assets_status',20)->nullable();
            $table->string('gst_relevant',20)->nullable();
            $table->string('inventory_item',20)->nullable();
            $table->string('store_unit_id',20)->nullable();
            $table->string('store_unit_name',100)->nullable();
            $table->string('rack',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 inactive, 2 delete');
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('store_item_masters');
    }
}
