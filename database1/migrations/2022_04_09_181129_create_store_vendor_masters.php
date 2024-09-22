<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreVendorMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_vendor_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code',20)->unique();
            $table->string('qr_code',20)->unique();
            $table->string('name',20)->nullable();
            $table->string('vendor_type_code',50)->nullable();
            $table->string('vendor_name',100)->nullable();
            $table->string('email',20)->nullable();
            $table->text('address')->nullable();
            $table->string('city',20)->nullable();
            $table->string('state',20)->nullable();
            $table->string('country',20)->nullable();
            $table->string('dl_no',50)->nullable();
            $table->string('license_no',20)->nullable();
            $table->string('mobile_no',100)->nullable();
            $table->string('phone_no',100)->nullable();
            $table->string('pan_no',100)->nullable();
            $table->string('gst_no',100)->nullable();
            $table->text('company_code')->nullable();
            $table->text('company_name')->nullable();
            $table->string('contract_person',200)->nullable();
            $table->string('mobile',100)->nullable();
            $table->string('phone',20)->nullable();
            $table->string('contract_email',20)->nullable();
            $table->string('bank_name',20)->nullable();
            $table->string('account_no',100)->nullable();
            $table->string('ifsc_code',20)->nullable();
            $table->text('term_condition_master_id')->nullable();
            $table->text('term_condition_master_text')->nullable();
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
        Schema::dropIfExists('store_vendor_masters');
    }
}
