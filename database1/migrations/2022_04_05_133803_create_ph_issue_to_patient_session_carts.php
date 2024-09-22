<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIssueToPatientSessionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_issue_to_patient_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',30)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('item_unit',20)->nullable();
            $table->string('item_category',20)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('batch_id',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('ptr',20)->nullable();
            $table->string('mrp',20)->nullable();
            $table->string('pack_qty',20)->nullable();
            $table->string('loose_qty',20)->nullable();
            $table->string('sgst',20)->nullable();
            $table->string('cgst',20)->nullable();
            $table->string('tax_amount',20)->nullable();
            $table->string('amount',20)->nullable();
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
        Schema::dropIfExists('ph_issue_to_patient_session_carts');
    }
}
