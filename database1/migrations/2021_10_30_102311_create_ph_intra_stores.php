<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_stores', function (Blueprint $table) {
            $table->id();
            $table->string('name',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_id',200)->nullable(); 
            $table->string('user_name',200)->nullable();
            $table->string('status',10)->nullable()->comment('1 pharmacy');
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
        Schema::dropIfExists('ph_intra_stores');
    }
}
