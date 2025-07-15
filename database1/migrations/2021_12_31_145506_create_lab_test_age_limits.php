<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabTestAgeLimits extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_test_age_limits', function (Blueprint $table) {
            $table->id();
            $table->string('test_code',100)->nullable();
            $table->string('age_from',100)->nullable();
            $table->string('from_year_month_day',100)->nullable();
            $table->string('age_to',100)->nullable();
            $table->string('to_year_month_day',100)->nullable();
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
        Schema::dropIfExists('lab_test_age_limits');
    }
}
