<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimDefineGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_define_groups', function (Blueprint $table) {
            $table->id();
            $table->string('soc_company_id',100)->nullable();
            $table->string('soc_company_name',100)->nullable();
            $table->text('company_id')->nullable();
            $table->text('ward_id')->nullable();
            $table->text('group_code')->nullable();
            $table->text('group_name')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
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
        Schema::dropIfExists('mediclaim_define_groups');
    }
}
