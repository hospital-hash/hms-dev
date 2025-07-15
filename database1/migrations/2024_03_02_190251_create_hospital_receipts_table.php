<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_receipts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->enum('type',['opd', 'ipd'])->nullable();
            $table->enum('type_for',['consultation', 'admission','service','package'])->nullable();
            $table->string('receipt_no')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 pending, 1 temporary, 2 permanent');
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
        Schema::dropIfExists('hospital_receipts');
    }
}
