<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimSurgicalPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_surgical_packages', function (Blueprint $table) {
            $table->id();
            $table->string('code',100)->nullable();
            $table->string('package_id')->nullable();
            $table->string('package_name')->nullable();
            $table->string('ward_master_id')->nullable();
            $table->string('ward_name')->nullable();
            $table->string('package_price')->nullable();
            $table->string('package_img',50)->nullable();
            $table->enum('package_for', ['opd', 'ipd']);
            $table->enum('service_status', [0, 1]);
            $table->enum('pharmacy_status', [0, 1]);
            $table->string('status')->default(1)->comment('0 deactive,1 active, 2 delete');
            $table->string('created_by_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('time_stamp',20)->nullable();
            $table->timestamps();
            // $table->unsignedBigInteger('tpa_id');
            // $table->foreign('tpa_id')->references('id')->on('tpa_masters')->onDelete('cascade');
            $table->string('tpa_id',50)->nullable();
            $table->string('tpa_name',50)->nullable();
            // $table->unsignedBigInteger('billing_head_master_id');
            // $table->foreign('billing_head_master_id')->references('id')->on('billing_head_masters')->onDelete('cascade');
            $table->string('billing_head_master_id',50)->nullable();
            $table->string('billing_head_master_name',50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mediclaim_surgical_packages');
    }
}
