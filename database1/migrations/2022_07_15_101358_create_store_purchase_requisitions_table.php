<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStorePurchaseRequisitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('pr_no',100)->nullable();
            $table->string('request_no',100)->nullable();
            $table->string('request_date',100)->nullable();
            $table->string('intra_store_id',100)->nullable();
            $table->string('intra_store_name',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('request_response_id',20)->nullable();
            $table->string('request_response_date',20)->nullable();
            $table->string('request_response_by_id',20)->nullable();
            $table->string('request_response_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('0 pending, 1 approve, 2 reject');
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
        Schema::dropIfExists('store_purchase_requisitions');
    }
}
