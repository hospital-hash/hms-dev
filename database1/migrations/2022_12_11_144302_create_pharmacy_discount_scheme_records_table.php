<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePharmacyDiscountSchemeRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pharmacy_discount_scheme_records', function (Blueprint $table) {
            $table->id();
            $table->enum('discount_for', ['OPD', 'IPD']);
            $table->string('company_id',10)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('ward_id',10)->nullable();
            $table->string('ward_name',100)->nullable();
            $table->string('sub_ward_id',10)->nullable();
            $table->string('sub_ward_name',100)->nullable();
            $table->string('start_date',20)->nullable();
            $table->string('end_date',20)->nullable();
            $table->enum('discount_for_issue_to_patient', ['true', 'false'])->default('false');
            $table->enum('discount_for_pharmacy_sale', ['true', 'false'])->default('false');
            $table->string('discount_type',20)->nullable();
            $table->string('discount_type_amount',20)->nullable();
            $table->enum('created_updated', ['created', 'updated','active','inactive','delete'])->default('created');
            $table->string('created_by_id',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_name',100)->nullable();
            $table->string('status',10)->default(1)->comment('1 active, 0 deactive, 2 delete');
            $table->string('timestamp',20)->nullable();
            $table->string('modify_id',20)->nullable();
            $table->Text('remarks')->nullable();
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
        Schema::dropIfExists('pharmacy_discount_scheme_records');
    }
}
