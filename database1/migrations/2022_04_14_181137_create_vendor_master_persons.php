<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorMasterPersons extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_master_persons', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_master_id')->nullable();
            $table->string('name',50)->nullable();
            $table->string('mobile',50)->nullable();
            $table->string('email',20)->nullable();
            $table->string('phone',20)->nullable();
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
        Schema::dropIfExists('vendor_master_persons');
    }
}
