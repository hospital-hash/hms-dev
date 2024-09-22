<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdPackageSessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_package_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',100)->nullable();
            $table->string('uhid',100)->nullable();
            $table->string('ipid',100)->nullable();
            $table->string('applicable_date',100)->nullable();
            $table->string('end_date',100)->nullable();
            $table->string('package_id',100)->nullable();
            $table->string('package_name',100)->nullable();
            $table->string('hospital_charge',100)->nullable();
            $table->string('pharmacy_charge',100)->nullable();
            $table->string('implants_charge',100)->nullable();
            $table->string('package_charge',100)->nullable();
            $table->string('discount_p',100)->nullable();
            $table->string('discount_r',100)->nullable();
            $table->string('net_package',100)->nullable();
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
        Schema::dropIfExists('ipd_package_session_carts');
    }
}
