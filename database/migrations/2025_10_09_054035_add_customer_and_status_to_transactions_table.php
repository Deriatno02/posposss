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
            $table->foreignId('id_customer')->nullable()->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'menunggu_konfirmasi', 'diproses', 'sedang_diproses', 'paid', 'failed', 'cancelled', 'expired', 'completed'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['id_customer']);
            $table->dropColumn(['id_customer', 'status']);
        });
    }
};
