<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreIndentReceivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_indent_receives', function (Blueprint $table) {
            $table->id();
            $table->string('receive_no',100)->nullable();
            $table->string('indent_pr_no',100)->nullable();
            $table->string('qr_code',100)->nullable();
            $table->string('store_id',100)->nullable();
            $table->string('store_name',100)->nullable();
            $table->string('date_of_request',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(0)->comment('1 receive');
            $table->string('time_stamps',20)->default(time());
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
        Schema::dropIfExists('store_indent_receives');
    }
}
