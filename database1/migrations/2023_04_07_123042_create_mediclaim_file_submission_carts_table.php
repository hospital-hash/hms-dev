<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimFileSubmissionCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_file_submission_carts', function (Blueprint $table) {
            $table->id();
            $table->string('cart_order_no',20)->nullable()->unique();
            $table->string('mediclaim_file_submission_id',20)->nullable();
            $table->string('tracker_id',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('company_id',20)->nullable();
            $table->string('department_id',20)->nullable();
            $table->string('ward_id',20)->nullable();
            $table->string('status',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('time_stamp',20)->nullable();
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
        Schema::dropIfExists('mediclaim_file_submission_carts');
    }
}
