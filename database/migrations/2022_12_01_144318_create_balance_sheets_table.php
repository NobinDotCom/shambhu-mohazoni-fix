<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBalanceSheetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('balance_sheets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('liability_capital')->default(0);
            $table->integer('liability_bank')->default(0);
            $table->integer('liability_supplier_due')->default(0);
            $table->integer('asset_customer_due')->default(0);
            $table->integer('asset_cash_in_hand')->default(0);
            $table->integer('asset_bank')->default(0);
            $table->integer('custom_field_1')->default(0);
            $table->integer('custom_field_2')->default(0);
            $table->integer('custom_field_3')->default(0);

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
        Schema::dropIfExists('balance_sheets');
    }
}
