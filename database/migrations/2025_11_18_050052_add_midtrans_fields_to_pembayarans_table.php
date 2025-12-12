<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('midtrans_transaction_id')->nullable()->after('no_transaksi');
            $table->string('midtrans_order_id')->nullable()->after('midtrans_transaction_id');
            $table->text('midtrans_response')->nullable()->after('midtrans_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn(['midtrans_transaction_id', 'midtrans_order_id', 'midtrans_response']);
        });
    }
};
