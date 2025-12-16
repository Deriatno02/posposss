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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('online_payment_type')->nullable()->after('payment_method');
            $table->string('payer_name')->nullable()->after('online_payment_type');
            $table->string('payer_phone')->nullable()->after('payer_name');
            $table->text('payer_address')->nullable()->after('payer_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['online_payment_type', 'payer_name', 'payer_phone', 'payer_address']);
        });
    }
};
