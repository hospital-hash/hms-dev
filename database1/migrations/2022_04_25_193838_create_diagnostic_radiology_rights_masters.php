<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticRadiologyRightsMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diagnostic_radiology_rights_masters', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_head_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('diagnostic_radiology_rights_masters');
    }
}
