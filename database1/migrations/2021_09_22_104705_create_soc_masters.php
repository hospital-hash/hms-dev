<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSocMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('soc_masters', function (Blueprint $table) {
            $table->id();
            $table->string('soc_master_code',50)->nullable();
            $table->string('effective_date',50)->nullable();
            $table->string('end_date',50)->nullable();
            $table->string('company_id',50)->nullable();
            $table->string('billing_head_id',50)->nullable();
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
        Schema::dropIfExists('soc_masters');
    }
}
