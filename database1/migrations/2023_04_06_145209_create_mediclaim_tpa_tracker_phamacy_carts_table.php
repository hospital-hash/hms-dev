<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediclaimTpaTrackerPhamacyCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mediclaim_tpa_tracker_phamacy_carts', function (Blueprint $table) {
            $table->id();
            $table->string('tracker_no',20)->nullable();
            $table->string('ipid',20)->nullable();
            $table->string('uhid',20)->nullable();
            $table->string('ph_intra_store_issue_to_patient_cart_id',20)->nullable();
            $table->string('item_name',20)->nullable();
            $table->string('loose_quantity',20)->nullable();
            $table->string('sale_tax_amt',20)->nullable();
            $table->string('sale_item_amount',20)->nullable();
            $table->string('status',20)->nullable();
            $table->string('center_code',20)->nullable();
            $table->string('created_by_id',10)->nullable();
            $table->string('created_by_name',30)->nullable();
            $table->string('time_stamp',20)->nullable();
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
        Schema::dropIfExists('mediclaim_tpa_tracker_phamacy_carts');
    }
}
