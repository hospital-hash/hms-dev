<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('role_id',200)->nullable();
            $table->string('center_code',200)->nullable();
            $table->integer('category_id')->nullable();
            $table->string('employee_code',20)->nullable();
            $table->string('designation_id',20)->nullable();
            $table->string('sir_name',20)->nullable();
            $table->string('name',100)->nullable();
            $table->string('login_name',100)->nullable();
            $table->string('user_type',100)->nullable();
            $table->string('opd_type',100)->nullable();
            $table->string('dob',20)->nullable();
            $table->string('age',20)->nullable();
            $table->string('gnder_id',20)->nullable();
            $table->string('email',100)->unique();
            $table->string('mobile',20)->nullable();
            $table->string('other_mobile',50)->nullable();
            $table->string('address',100)->nullable();
            $table->string('city',50)->nullable();
            $table->string('state',50)->nullable();
            $table->string('pin_code',50)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('wallet_balance')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
