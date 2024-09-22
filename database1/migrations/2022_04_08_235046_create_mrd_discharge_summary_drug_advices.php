<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrdDischargeSummaryDrugAdvices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrd_discharge_summary_drug_advices', function (Blueprint $table) {
            $table->id();
            $table->string('mrd_discharge_summary_id',30)->nullable();
            $table->string('session_id',30)->nullable();
            $table->string('item_id',30)->nullable();
            $table->string('item_name',30)->nullable();
            $table->string('drug_adv_id',30)->nullable();
            $table->string('drug_adv_name',30)->nullable();
            $table->string('duragion_session',30)->nullable();
            $table->string('duragion_time',30)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approve, 0 pending');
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
        Schema::dropIfExists('mrd_discharge_summary_drug_advices');
    }
}
