<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminDiscountPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_discount_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('permission_type',50)->nullable();
            $table->string('permission',50)->nullable();
            $table->string('status',10)->default(1)->comment('0 approvel, 1 direct, 2 reject');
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
        Schema::dropIfExists('admin_discount_permissions');
    }
}
