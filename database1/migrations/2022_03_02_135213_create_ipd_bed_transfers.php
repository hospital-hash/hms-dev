<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdBedTransfers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_bed_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no',50)->nullable();
            $table->string('uhid',50)->nullable();
            $table->string('ipid',50)->nullable();
            $table->string('qr_code',50)->nullable();
            $table->string('patient_name',20)->nullable();
            $table->string('admission_date',30)->nullable();
            $table->string('from_ward_id',20)->nullable();
            $table->string('from_ward_name',50)->nullable();
            $table->string('from_bed_id',30)->nullable();
            $table->string('from_bed_name',30)->nullable();
            $table->string('to_ward_id',20)->nullable();
            $table->string('to_ward_name',50)->nullable();
            $table->string('to_bed_id',30)->nullable();
            $table->string('to_bed_name',30)->nullable();
            $table->string('transfer_date',30)->nullable();
            $table->Text('remark')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment(' 0 pending, 1 done.');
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
        Schema::dropIfExists('ipd_bed_transfers');
    }
}
