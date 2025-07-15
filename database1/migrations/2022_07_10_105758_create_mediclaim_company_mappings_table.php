<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimCompanyMappingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_company_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('company_id',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('check_list_id',100)->nullable();
            $table->string('check_list_name',100)->nullable();
            $table->string('status',10)->default(0)->comment('0 pending, 1 Approved, 2 delete');
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('timestamp',20)->nullable(time());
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
        Schema::dropIfExists('mediclaim_company_mappings');
    }
}
