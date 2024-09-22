<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingProMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marketing_pro_masters', function (Blueprint $table) {
            $table->id();
            $table->string('type',20)->nullable();
            $table->string('code',50)->nullable();
            $table->string('name',100)->nullable();
            $table->string('email_id',100)->nullable();
            $table->string('phone_no',100)->nullable();
            $table->string('mobile_no',100)->nullable();
            $table->Text('address')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->integer('pin_code_id')->nullable();
            $table->string('fax_number',20)->nullable();
            $table->string('dependent',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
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
        Schema::dropIfExists('marketing_pro_masters');
    }
}
