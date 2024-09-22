<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplainTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complain_tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->string('ticket_no')->nullable()->unique();
            $table->unsignedBigInteger('complain_type_master_id');  
            $table->foreign('complain_type_master_id')->references('id')->on('complain_type_masters')->onDelete('cascade');
            $table->unsignedBigInteger('to_user_id');  
            $table->foreign('ph_intra_store_id')->references('id')->on('ph_intra_stores')->onDelete('cascade');
            $table->unsignedBigInteger('ph_intra_store_id');  
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('from_user_id');  
            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('title')->nullable()->comment('complain for');
            $table->longText('description',20)->nullable();
            $table->string('complain_image',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',50)->nullable();
            $table->string('time_stamps',20)->default(time());
            $table->string('status',10)->default(0)->comment('0 pending, 1 temporary, 2 permanent');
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
        Schema::dropIfExists('complain_tickets');
    }
}
