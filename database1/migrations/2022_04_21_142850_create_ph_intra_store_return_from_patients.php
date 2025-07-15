<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreReturnFromPatients extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_return_from_patients', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',30)->nullable();
            $table->string('store_id',30)->nullable();
            $table->string('store_name',30)->nullable();
            $table->string('ip_id',30)->nullable();
            $table->string('uh_id',30)->nullable();
            $table->string('patient_name',20)->nullable();
            $table->string('patient_addr',20)->nullable();
            $table->string('doctor_code',20)->nullable();
            $table->string('doctor_name',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('company_name',20)->nullable();
            $table->string('base_amount',20)->nullable();
            $table->string('tax_amount',20)->nullable();
            $table->string('round_of',20)->nullable();
            $table->string('net_amount',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 issue to patient, 0 return, 2 delete');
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
        Schema::dropIfExists('ph_intra_store_return_from_patients');
    }
}
