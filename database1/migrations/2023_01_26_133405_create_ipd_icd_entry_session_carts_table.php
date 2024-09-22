<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdIcdEntrySessionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_icd_entry_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('sessionId',100)->nullable();
            $table->string('ipd_final_diagnostic_id',100)->nullable();
            $table->string('diagno_code',100)->nullable();
            $table->string('diagno_name',100)->nullable();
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
        Schema::dropIfExists('ipd_icd_entry_session_carts');
    }
}
