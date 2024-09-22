<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimPackageDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_package_details', function (Blueprint $table) {
            $table->id();
            $table->string('group_code',100)->nullable();
            $table->string('group_name',100)->nullable();
            $table->string('package_id',100)->nullable();
            $table->string('package_name',200)->nullable();
            $table->string('efetive_date',100)->nullable();
            $table->string('ward_id',100)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('los',200)->nullable();
            $table->string('hospital_charge',100)->nullable();
            $table->string('pharmacy_charge',100)->nullable();
            $table->string('implants_charge',100)->nullable();
            $table->string('total_charge',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('created_by_id',100)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('center_code',100)->nullable();
            $table->string('status',10)->default(1)->comment('0 in-active, 1 active');
            $table->string('timestamps',100)->nullable(time());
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
        Schema::dropIfExists('mediclaim_package_details');
    }
}
