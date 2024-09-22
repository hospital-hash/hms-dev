<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalRoomMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospital_room_masters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('room_for',20)->nullable();
            $table->string('room_name',20)->nullable();
            $table->string('room_number',20)->nullable();
            $table->string('floor',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('department_name',20)->nullable();
            $table->string('service_head_id',20)->nullable();
            $table->string('service_head_name',20)->nullable();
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
        Schema::dropIfExists('hospital_room_masters');
    }
}
