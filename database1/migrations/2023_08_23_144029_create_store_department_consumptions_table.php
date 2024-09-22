<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreDepartmentConsumptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_department_consumptions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique()->index();
            $table->integer('depatment_id')->nullable()->index();
            $table->string('depatment_name',50)->nullable()->index();
            $table->integer('item_id')->nullable()->index();
            $table->string('item_name',50)->nullable()->index();
            $table->integer('unit_id')->nullable()->index();
            $table->string('unit_name',50)->nullable()->index();
            $table->string('batch_no',50)->nullable()->index();
            $table->string('model_no',50)->nullable()->index();
            $table->string('exp_date',50)->nullable()->index();
            $table->double('total_qty',10,2)->nullable()->index();
            $table->double('consumption_qty',10,2)->nullable()->index();
            $table->double('ptr_amt',10,2)->nullable()->index();
            $table->double('mrp_amt',10,2)->nullable()->index();
            $table->string('created_by_id',20)->nullable()->index();
            $table->string('created_by_name',50)->nullable()->index();
            $table->string('center_code',20)->nullable()->index();
            $table->string('time_stamps',20)->default(time())->index();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete')->index();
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
        Schema::dropIfExists('store_department_consumptions');
    }
}
