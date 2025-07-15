<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationMasters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organization_masters', function (Blueprint $table) {
            $table->id();
            $table->string('hospita_name',100)->nullable();
            $table->string('mobile',100)->nullable();
            $table->string('fax',100)->nullable();
            $table->string('country_id',10)->nullable();
            $table->string('state_id',10)->nullable();
            $table->string('city_id',10)->nullable();
            $table->Text('address')->nullable();
            $table->string('website_url',100)->nullable();
            $table->string('logo',100)->nullable();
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
        Schema::dropIfExists('organization_masters');
    }
}
