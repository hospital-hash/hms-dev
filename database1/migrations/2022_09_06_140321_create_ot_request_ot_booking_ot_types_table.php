<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtRequestOtBookingOtTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ot_request_ot_booking_ot_types', function (Blueprint $table) {
            $table->id();
            $table->string('ot_request_booking_id',30)->nullable();
            $table->string('weight',100)->nullable();
            $table->string('birth_date',100)->nullable();
            $table->string('birth_time',100)->nullable();
            $table->string('gender_id',100)->nullable();
            $table->string('gender_name',100)->nullable();
            $table->string('delivery_type_id',100)->nullable();
            $table->string('delivery_type_name',100)->nullable();
            $table->string('birth_type_id',100)->nullable();
            $table->string('birth_type_name',100)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(2)->comment('1 active, 2 deactive');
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
        Schema::dropIfExists('ot_request_ot_booking_ot_types');
    }
}
