<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhItemTypeMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_item_type_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name',200)->nullable();
            $table->string('prefix',50)->nullable()->unique();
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
        Schema::dropIfExists('ph_item_type_masters');
    }
}
