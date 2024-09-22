<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabMemoSessionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_memo_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_code')->nullable();
            $table->string('test_id')->nullable();
            $table->string('test_code')->nullable();
            $table->longText('testMemo')->nullable();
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
        Schema::dropIfExists('lab_memo_sessions');
    }
}
