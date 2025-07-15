<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreReceives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_receives', function (Blueprint $table) {
            $table->id();
            $table->string('type',30)->nullable();
            $table->string('receive_no',30)->nullable();
            $table->string('requisition_no',30)->nullable();
            $table->string('request_date',100)->nullable();
            $table->string('from_department_id',20)->nullable();
            $table->string('to_department_id',20)->nullable();
            $table->string('to_department_name',20)->nullable();
            $table->string('request_by_id',20)->nullable();
            $table->string('request_by_name',20)->nullable();
            $table->string('issue_by_id',20)->nullable();
            $table->string('issue_by_name',20)->nullable();
            $table->string('issue_no',20)->nullable();
            $table->Text('remarks')->nullable();
            $table->string('issue_type',10)->default('request')->comment('request, direct');
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(0)->comment('1 approve, 0 pending, 2 reject');
            $table->string('timestamp',20)->nullable();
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
        Schema::dropIfExists('ph_intra_store_receives');
    }
}
