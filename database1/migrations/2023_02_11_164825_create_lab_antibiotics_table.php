<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabAntibioticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_antibiotics', function (Blueprint $table) {
            $table->id();
            $table->string('code',20)->nullable();
            $table->string('method',100)->nullable();
            $table->string('name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active, 2 delete');
            $table->string('time_stamp',20)->nullable(time());
            $table->timestamps();
            $table->string('lab_organism_id',20)->nullable();
            $table->string('lab_organism_name',100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lab_antibiotics');
    }
}
