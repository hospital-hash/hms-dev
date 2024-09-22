<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimTpaTrackerDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_tpa_tracker_documents', function (Blueprint $table) {
            $table->id();
            $table->string('uhid',100)->nullable();
            $table->string('ipid',100)->nullable();
            $table->text('document_file_name')->nullable();
            $table->string('document_file',100)->nullable();
            $table->string('status',10)->default(0)->comment('0 pending, 1 Approved, 2 delete');
            $table->text('remarks')->nullable();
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
        Schema::dropIfExists('mediclaim_tpa_tracker_documents');
    }
}
