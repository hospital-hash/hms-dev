<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhIntraStoreReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ph_intra_store_returns', function (Blueprint $table) {
            $table->id();
            $table->string('request_no',30)->nullable()->unique();
            $table->string('order_no',30)->nullable()->unique();
            $table->string('store_id',30)->nullable();
            $table->string('store_name',30)->nullable();
            $table->string('base_amount',20)->nullable();
            $table->string('tax_amount',20)->nullable();
            $table->string('round_of',20)->nullable();
            $table->string('net_amount',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('receive_by_id',20)->nullable();
            $table->string('receive_by_name',20)->nullable();
            $table->string('receive_date',20)->nullable();
            $table->string('status',10)->default(0)->comment('0 intra store return, 1 pharmacy receive, 2 pharmacy reject');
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
        Schema::dropIfExists('ph_intra_store_returns');
    }
}
