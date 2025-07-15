<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_head_id',100)->nullable();
            $table->string('expense_head_name',100)->nullable();
            $table->string('expense_for',100)->nullable()->comment('Hospital, Pharmacy');
            $table->text('narration')->nullable();
            $table->string('date',100)->nullable();
            $table->string('amount',100)->nullable();
            $table->string('payment_mode',20)->nullable();
            $table->string('bank_id',100)->nullable();
            $table->string('cheque_date',100)->nullable();
            $table->string('check_number',100)->nullable();
            $table->string('online_payment_type_id',100)->nullable();
            $table->string('online_card_number',100)->nullable();
            $table->string('online_bank_id',100)->nullable();
            $table->string('online_reference_no',100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',20)->nullable();
            $table->string('created_by_name',20)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 inactive, 2 delete');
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
        Schema::dropIfExists('expenses');
    }
}
