<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoleModuleActions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('role_module_actions', function (Blueprint $table) {
            $table->id();
            $table->string('role_id',50)->nullable();
            $table->string('role_module_id',100)->nullable();
            $table->string('parent_id',50)->nullable();
            $table->string('name',50)->nullable();
            $table->string('route_url',50)->nullable();
            $table->string('short_url',50)->nullable();
            $table->string('api_url',200)->nullable();
            $table->string('parameters',20)->nullable();
            $table->string('status',10)->default(1)->comment('0 inactive, 1 active, 2 delete');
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
        Schema::dropIfExists('role_module_actions');
    }
}
