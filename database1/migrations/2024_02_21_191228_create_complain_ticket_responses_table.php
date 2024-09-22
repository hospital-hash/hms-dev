<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplainTicketResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complain_ticket_responses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->nullable()->unique();
            $table->unsignedBigInteger('complain_ticket_id');  
            $table->foreign('complain_ticket_id')->references('id')->on('complain_tickets')->onDelete('cascade');
            $table->enum('response_status',['requested', 'respondent'])->nullable();
            $table->unsignedBigInteger('to_user_id');  
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('from_user_id');  
            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('title')->nullable()->comment('complain for');
            $table->longText('remkars',20)->nullable();
            $table->string('response_image',20)->nullable();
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
        Schema::dropIfExists('complain_ticket_responses');
    }
}
