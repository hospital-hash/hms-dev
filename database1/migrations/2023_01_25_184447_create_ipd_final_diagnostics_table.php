<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdFinalDiagnosticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_final_diagnostics', function (Blueprint $table) {
            $table->id();
            $table->string('code',100)->nullable();
            $table->text('name')->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('center_code',100)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('time_stamp',20)->nullable(time());
            $table->timestamps();
            $table->string('ipd_diagnostic_type_id',100)->nullable();
            $table->text('ipd_diagnostic_type_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ipd_final_diagnostics');
    }
}
