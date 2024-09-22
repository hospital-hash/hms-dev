<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimDefinePackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_define_packages', function (Blueprint $table) {
            $table->id();
            $table->string('group_code',100)->nullable();
            $table->string('group_name',100)->nullable();
            $table->string('package_head_id',100)->nullable();
            $table->string('package_head_name',100)->nullable();
            $table->string('package_name',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->nullable()->comment('0 in-active, 1 active');
            $table->string('timestamps',100)->nullable(time());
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
        Schema::dropIfExists('mediclaim_define_packages');
    }
}
