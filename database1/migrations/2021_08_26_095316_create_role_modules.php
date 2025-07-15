<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoleModules extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('role_modules', function (Blueprint $table) {
            $table->id();
            $table->integer('order_by')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('parent_id')->nullable();
            $table->string('name',100)->nullable();
            $table->string('route_url',100)->nullable();
            $table->string('short_url',100)->nullable();
            $table->string('api_url',100)->nullable();
            $table->string('parameters',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('role_modules');
    }
}
