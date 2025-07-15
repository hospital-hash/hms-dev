<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreRequisitions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('requisition_no',30)->nullable();
            $table->string('requisition_date',100)->nullable();
            $table->string('intra_store_id',20)->nullable();
            $table->string('intra_store_name',20)->nullable();
            $table->string('user_id',20)->nullable();
            $table->string('user_name',20)->nullable();
            $table->string('purpose_of_request',20)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('approved_by_id',20)->nullable();
            $table->string('approved_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approve, 0 pending, 2 reject');
            $table->string('status',10)->default(0)->comment('1 approve, 0 pending');
            $table->string('timestamp',20)->nullable();
            $table->string('update_timestamp',20)->nullable();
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
        Schema::dropIfExists('ph_intra_store_requisitions');
    }
}
