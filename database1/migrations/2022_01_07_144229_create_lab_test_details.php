<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabTestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_test_details', function (Blueprint $table) {
            $table->id();
            $table->string('test_code',100)->nullable();
            $table->string('gender_id',100)->nullable();
            $table->string('gender_name',100)->nullable();
            $table->string('normal_value_range',100)->nullable();
            $table->string('normal_value_detail',100)->nullable();
            $table->string('panic_value_lower',100)->nullable();
            $table->string('panic_value_higher',100)->nullable();
            $table->string('age_from_number',100)->nullable();
            $table->string('age_from_month_year_days',100)->nullable();
            $table->string('age_to_number',100)->nullable();
            $table->string('age_to_month_year_days',100)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('user_id',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('lab_test_details');
    }
}
