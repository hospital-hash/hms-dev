<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncentiveIncentiveMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incentive_incentive_masters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('order_id',20)->nullable()->unique();
            $table->string('company_id',20)->nullable();
            $table->string('billing_head_id',20)->nullable();
            $table->string('incentive_for',30)->nullable();
            $table->string('permission_status',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 in-active, 1 active, 2 deleted');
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
        Schema::dropIfExists('incentive_incentive_masters');
    }
}
