<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrdDischargeSummaries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrd_discharge_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('code',30)->nullable();
            $table->string('uhid',30)->nullable();
            $table->string('opid_ipid',30)->nullable();
            $table->string('type',30)->nullable();
            $table->string('date_of_discharge',30)->nullable();
            $table->longText('final_diagnosis')->nullable();
            $table->longText('chief_complain_id')->nullable();
            $table->longText('chief_complain_text')->nullable();
            $table->longText('present_complaints_id')->nullable();
            $table->longText('present_complaints_text')->nullable();
            $table->longText('medical_history_id')->nullable();
            $table->longText('medical_history_text')->nullable();
            $table->longText('surgical_history_id')->nullable();
            $table->longText('surgical_history_text')->nullable();
            $table->longText('lmp')->nullable();
            $table->longText('edd')->nullable();
            $table->longText('gravida_para')->nullable();
            $table->longText('family_history_id')->nullable();
            $table->longText('family_history_text')->nullable();
            $table->longText('known_allergies')->nullable();
            $table->longText('all_other_signficant_location')->nullable();
            $table->longText('local_examination_id')->nullable();
            $table->longText('local_examination_text')->nullable();
            $table->longText('operative_note_text')->nullable();
            $table->longText('treatment_given_id')->nullable();
            $table->longText('treatment_given_text')->nullable();
            $table->longText('investigation')->nullable();
            $table->longText('radiology_note')->nullable();
            $table->string('nature_of_discharge',20)->nullable();
            $table->longText('advaice_on_discharge_id')->nullable();
            $table->longText('advaice_on_discharge_text')->nullable();
            $table->longText('diet_advice')->nullable();
            $table->longText('other_information')->nullable();
            $table->string('follow_up',200)->nullable();
            $table->string('follow_up_date',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 final submit, 0 save, 2 cancelled');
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
        Schema::dropIfExists('mrd_discharge_summaries');
    }
}
