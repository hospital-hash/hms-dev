<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdCompanyWardChanges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_company_ward_changes', function (Blueprint $table) {
            $table->id();
            $table->string('order_no',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid',50)->nullable();
            $table->string('patient_name',200)->nullable();
            $table->string('old_company_id',30)->nullable();
            $table->string('old_company_name',20)->nullable();
            $table->string('old_sub_ward_id',50)->nullable();
            $table->string('old_sub_ward_name',30)->nullable();
            $table->string('new_company_id',30)->nullable();
            $table->string('new_company_name',20)->nullable();
            $table->string('new_sub_ward_id',50)->nullable();
            $table->string('new_sub_ward_name',30)->nullable();
            $table->string('from_date',30)->nullable();
            $table->string('to_date',20)->nullable();
            $table->string('remarks',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment(' 0 pending, 1 done.');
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
        Schema::dropIfExists('ipd_company_ward_changes');
    }
}
