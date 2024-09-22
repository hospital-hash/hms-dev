<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebsiteSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title',200)->nullable();
            $table->string('name',200)->nullable();
            $table->string('website',200)->nullable();
            $table->string('structure',200)->nullable();
            $table->string('path',200)->nullable();
            $table->string('model',200)->nullable();
            $table->string('view',200)->nullable();
            $table->string('controller',200)->nullable();
            $table->string('assets',200)->nullable();
            $table->string('system',200)->nullable();
            $table->string('version',200)->nullable();
            $table->string('license_no',200)->nullable();
            $table->string('gst_no',200)->nullable();
            $table->string('opd',200)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 in-active, 2 delete');
            $table->string('add_date',20)->nullable();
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
        Schema::dropIfExists('website_settings');
    }
}
