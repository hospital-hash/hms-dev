<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhVenderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_vender_details', function (Blueprint $table) {
            $table->id();
            $table->string('name',50)->nullable();
            $table->string('mobile',50)->nullable();
            $table->string('phone',50)->nullable();
            $table->string('email',50)->nullable();
            $table->Text('address')->nullable();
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
        Schema::dropIfExists('ph_vender_details');
    }
}
