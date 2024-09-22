<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountCounterVerifiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_counter_verifies', function (Blueprint $table) {
            $table->id();
            $table->string('type',20)->nullable()->index();
            $table->integer('statment_id')->nullable()->index();
            $table->string('statemnt_no',20)->nullable()->unique()->index();
            $table->text('remarks')->nullable();
            $table->string('center_code',20)->nullable()->index();
            $table->string('created_by_id',20)->nullable()->index();
            $table->string('created_by_name',20)->nullable()->index();
            $table->string('status',10)->default(1)->comment('0 deactive, 1 active, 2 delete')->index();
            $table->string('timestamp',20)->nullable(time())->index();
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
        Schema::dropIfExists('account_counter_verifies');
    }
}
