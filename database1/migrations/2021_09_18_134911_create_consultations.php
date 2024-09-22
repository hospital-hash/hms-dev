<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->integer('member_id')->nullable();
            $table->string('appt_no',30)->nullable();
            $table->string('member_code',30)->nullable();
            $table->string('opid',30)->nullable();
            $table->integer('company_id')->nullable();
            $table->string('ref_letter_no',50)->nullable();
            $table->string('id_card_no',50)->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('doctor_id')->nullable();
            $table->integer('consultation_type_id')->nullable();
            $table->string('consulting_charge',100)->nullable();
            $table->integer('referral_type_id')->nullable();
            $table->integer('referral_doctor_id')->nullable();
            $table->string('discount_type',30)->nullable();
            $table->string('discount_amt',30)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('chief_complain',100)->nullable();
            $table->string('paid_amt',100)->nullable();
            $table->string('mlc',100)->nullable();
            $table->string('religion',100)->nullable();
            $table->string('payment_mode',30)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('consultations');
    }
}
