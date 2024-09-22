<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStoreIndentItemIssueQrCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_indent_item_issue_qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable()->unique();
            $table->string('requestion_no',50)->nullable()->index();
            $table->string('cart_id',50)->nullable()->index();
            $table->string('issue_type',20)->nullable()->index();
            $table->string('issue_code',50)->nullable()->index();
            $table->string('qr_code',50)->nullable()->index();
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
        Schema::dropIfExists('store_indent_item_issue_qr_codes');
    }
}
