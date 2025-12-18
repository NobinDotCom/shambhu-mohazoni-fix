<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusToTransactionPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if( ! Schema::hasColumn('transaction_payments', 'status') )
        {
            Schema::table('transaction_payments', function (Blueprint $table) {
                $table->integer('status')->default(0)->comment('o pending, 1 active');
            });
        }
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if( Schema::hasColumn('transaction_payments', 'status') )
        {
            Schema::table('transaction_payments', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
}
