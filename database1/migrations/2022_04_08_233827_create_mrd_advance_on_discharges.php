<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrdAdvanceOnDischarges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mrd_advance_on_discharges', function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 de-active, 2 delete');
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
        Schema::dropIfExists('mrd_advance_on_discharges');
    }
}
