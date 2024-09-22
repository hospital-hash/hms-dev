<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdTpaPacakageSessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_tpa_pacakage_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_code',30)->nullable();
            $table->string('ipid',30)->nullable();
            $table->string('uhid',30)->nullable();
            $table->string('billing_head_master_id',30)->nullable();
            $table->string('billing_head_master_name',30)->nullable();
            $table->string('package_id',30)->nullable();
            $table->string('package_name',30)->nullable();
            $table->string('applicable_date',30)->nullable();
            $table->string('end_date',30)->nullable();
            $table->string('package_price',30)->nullable();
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
        Schema::dropIfExists('ipd_tpa_pacakage_session_carts');
    }
}
