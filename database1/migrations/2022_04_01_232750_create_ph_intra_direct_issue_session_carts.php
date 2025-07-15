<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraDirectIssueSessionCarts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_direct_issue_session_carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id',100)->nullable();
            $table->string('item_name',100)->nullable();
            $table->string('item_id',20)->nullable();
            $table->string('batch_no',100)->nullable();
            $table->string('batch_id',100)->nullable();
            $table->string('item_ptr',100)->nullable();
            $table->string('exp_date',100)->nullable();
            $table->string('item_mrp',100)->nullable();
            $table->string('item_sys_qty',100)->nullable();
            $table->string('pack_qty',100)->nullable();
            $table->string('item_unit',20)->nullable();
            $table->string('issue_quantity',20)->nullable();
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
        Schema::dropIfExists('ph_intra_direct_issue_session_carts');
    }
}
