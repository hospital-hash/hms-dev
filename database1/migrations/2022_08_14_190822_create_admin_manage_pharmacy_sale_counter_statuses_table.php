<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminManagePharmacySaleCounterStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_manage_pharmacy_sale_counter_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('permission_type',100)->nullable();
            $table->string('permission',100)->nullable();
            $table->string('status',20)->nullable();
            $table->string('timestamp')->nullable();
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
        Schema::dropIfExists('admin_manage_pharmacy_sale_counter_statuses');
    }
}
