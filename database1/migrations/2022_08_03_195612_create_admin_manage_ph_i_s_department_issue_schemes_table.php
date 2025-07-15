<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminManagePhISDepartmentIssueSchemesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_manage_ph_i_s_department_issue_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('scheme_type',100)->nullable();
            $table->string('scheme_type_amt',100)->nullable();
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
        Schema::dropIfExists('admin_manage_ph_i_s_department_issue_schemes');
    }
}
