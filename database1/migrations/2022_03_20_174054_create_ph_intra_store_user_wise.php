<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreUserWise extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_user_wise', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',20)->nullable();
            $table->string('intra_store_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('create_by_id',200)->nullable(); 
            $table->string('created_by_name',200)->nullable();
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
        Schema::dropIfExists('ph_intra_store_user_wise');
    }
}
