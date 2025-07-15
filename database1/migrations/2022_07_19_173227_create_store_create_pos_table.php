<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreCreatePosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_create_pos', function (Blueprint $table) {
            $table->id();
            $table->string('po_no',100)->nullable();
            $table->string('pr_no',100)->nullable();
            $table->string('vendor_id',100)->nullable();
            $table->string('vendor_name',200)->nullable();
            $table->string('currency',20)->nullable();
            $table->text('remarks')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(0)->comment('0 pending, 1 Approve level one, 2 approve level two, 3 release po');
            $table->text('approve_lavel_one_remarks')->nullable();
            $table->string('approve_one_by_id',100)->nullable();
            $table->string('approve_one_by_name',100)->nullable();
            $table->string('approval_one_date',100)->nullable();
            $table->text('approve_lavel_two_remarks')->nullable();
            $table->string('approve_two_by_id',100)->nullable();
            $table->string('approve_two_by_name',100)->nullable();
            $table->string('approval_two_date',100)->nullable();
            $table->string('time_stamps',100)->nullable();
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
        Schema::dropIfExists('store_create_pos');
    }
}
