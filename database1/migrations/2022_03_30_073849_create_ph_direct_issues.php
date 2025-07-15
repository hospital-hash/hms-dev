<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhDirectIssues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_direct_issues', function (Blueprint $table) {
            $table->id();
            $table->string('issue_no',30)->nullable();
            $table->string('issue_type',30)->nullable();
            $table->string('issue_date',100)->nullable();
            $table->string('from_depatment_id',20)->nullable();
            $table->string('from_depatment_name',100)->nullable();
            $table->string('to_depatment_id',100)->nullable();
            $table->string('to_depatment_name',100)->nullable();
            $table->string('item_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('batch_no',20)->nullable();
            $table->string('batch_id',20)->nullable();
            $table->string('exp_date',20)->nullable();
            $table->string('ptr',20)->nullable();
            $table->string('mrp',20)->nullable();
            $table->string('batch_qty',20)->nullable();
            $table->string('pack_qty',20)->nullable();
            $table->string('system_qty',20)->nullable();
            $table->string('unit',20)->nullable();
            $table->string('issue_qty',20)->nullable();
            $table->string('remarks',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approved, 0 pending, 2 reject');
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
        Schema::dropIfExists('ph_direct_issues');
    }
}
