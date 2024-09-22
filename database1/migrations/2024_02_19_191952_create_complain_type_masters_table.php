<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplainTypeMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complain_type_masters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('code')->nullable()->unique();
            $table->string('name',30)->nullable();
            $table->unsignedBigInteger('department_id');  
            $table->foreign('department_id')->references('id')->on('hospital_sub_departments')->onDelete('cascade');
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 in-active, 1 active, 2 Deleted');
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
        Schema::dropIfExists('complain_type_masters');
    }
}
