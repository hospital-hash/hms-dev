<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhTermConditionMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_term_condition_masters', function (Blueprint $table) {
            $table->id();
            $table->string('ph_term_condition_type_id',50)->nullable();
            $table->string('name',50)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive');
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
        Schema::dropIfExists('ph_term_condition_masters');
    }
}
