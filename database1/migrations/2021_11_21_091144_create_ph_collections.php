<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhCollections extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_collections', function (Blueprint $table) {
            $table->id();
            $table->string('pharmacy',30)->default('pharmacy_collection');
            $table->string('base_price',100)->nullable();
            $table->string('tax_amount',100)->nullable();
            $table->string('payable_amount',100)->nullable();
            $table->string('collect_amt',100)->nullable();
            $table->string('paid_amt',100)->nullable();
            $table->string('round_of',100)->nullable();
            $table->string('counter_value',100)->nullable();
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
        Schema::dropIfExists('ph_collections');
    }
}
