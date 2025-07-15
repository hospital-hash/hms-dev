<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhVendorMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_vendor_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code',50)->nullable();
            $table->string('name',100)->nullable();
            $table->string('ph_vendor_type_id',50)->nullable();
            $table->string('email',100)->nullable();
            $table->string('mobile',50)->nullable();
            $table->string('gender_id',50)->nullable();
            $table->string('phone_no',50)->nullable();
            $table->Text('address')->nullable();
            $table->string('country_id',50)->nullable();
            $table->string('state_id',50)->nullable();
            $table->string('city_id',50)->nullable();
            $table->string('area',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->string('id_type',50)->nullable();
            $table->string('id_number',50)->nullable();
            $table->string('pan_no',50)->nullable();
            $table->string('gst_no',50)->nullable();
            $table->string('credit_periode',100)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('bank_name',50)->nullable();
            $table->string('account_holder_name',50)->nullable();
            $table->string('account_no',50)->nullable();
            $table->string('ifsc_code',50)->nullable();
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
        Schema::dropIfExists('ph_vendor_masters');
    }
}
