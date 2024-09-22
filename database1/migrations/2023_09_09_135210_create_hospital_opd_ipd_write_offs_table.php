<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalOpdIpdWriteOffsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_opd_ipd_write_offs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique()->index();
            $table->enum('module', ['OPD', 'OPD'])->nullable()->index();
            $table->string('opid_ipid',50)->nullable()->index();
            $table->double('write_off_amt',10,2)->nullable()->index();
            $table->string('created_by_id',20)->nullable()->index();
            $table->string('created_by_name',50)->nullable()->index();
            $table->string('center_code',20)->nullable()->index();
            $table->string('time_stamps',20)->default(time())->index();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete')->index();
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
        Schema::dropIfExists('hospital_opd_ipd_write_offs');
    }
}
