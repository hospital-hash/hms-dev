<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserRoleManagements extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_role_managements', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',20)->nullable();
            $table->string('role_id',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 paid, 0 unpaid, 2 delete');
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
        Schema::dropIfExists('user_role_managements');
    }
}
