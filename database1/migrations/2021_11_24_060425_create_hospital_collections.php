<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalCollections extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_collections', function (Blueprint $table) {
            $table->id();
            $table->string('collecton',30)->nullable();
            $table->string('collecton_type',30)->nullable();
            $table->string('collection_type_id',100)->nullable();
            $table->string('amount',100)->nullable();
            $table->string('payment_mode',100)->nullable();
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
        Schema::dropIfExists('hospital_collections');
    }
}
