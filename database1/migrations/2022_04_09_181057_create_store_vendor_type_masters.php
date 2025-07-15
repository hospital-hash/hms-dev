<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreVendorTypeMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_vendor_type_masters', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_type_code',20)->nullable();
            $table->string('name',20)->nullable();
            $table->text('item_type_code')->nullable();
            $table->text('item_type_name')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 deactive, 0 in-active, 2 delete');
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
        Schema::dropIfExists('store_vendor_type_masters');
    }
}
