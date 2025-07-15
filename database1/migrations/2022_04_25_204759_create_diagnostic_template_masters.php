<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticTemplateMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diagnostic_template_masters', function (Blueprint $table) {
            $table->id();
            $table->longtext('service_head_id')->nullable();
            $table->longtext('service_head_name')->nullable();
            $table->longtext('service_master_id')->nullable();
            $table->longtext('service_master_name')->nullable();
            $table->text('template_title')->nullable();
            $table->longtext('template_details')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('diagnostic_template_masters');
    }
}
