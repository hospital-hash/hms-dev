<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserRolePermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('member_type',100)->nullable();
            $table->string('member_code',100)->nullable();
            $table->string('member_id',100)->nullable();
            $table->string('member_name',100)->nullable();
            $table->string('user_role_code',100)->nullable();
            $table->string('user_role_name',100)->nullable();
            $table->string('role_id',100)->nullable();
            $table->string('role_name',100)->nullable();
            $table->string('role_module_id',100)->nullable();
            $table->string('role_module_name',100)->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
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
        Schema::dropIfExists('user_role_permissions');
    }
}
