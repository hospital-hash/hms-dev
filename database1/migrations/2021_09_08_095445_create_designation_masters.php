<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDesignationMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('designation_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name',100)->nullable();
            $table->string('overtime',20)->default('false')->comment('true, false');
            $table->string('Vaccination',20)->default('false')->comment('true, false');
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
        Schema::dropIfExists('designation_masters');
    }
}
