<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, expand the enum to include new values
        DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'menunggu_konfirmasi', 'diproses', 'sedang_diproses', 'sedang_dikirim', 'paid', 'failed', 'cancelled', 'expired', 'completed', 'dikirim', 'selesai') DEFAULT 'pending'");

        // Update existing status values to match new enum
        DB::statement("UPDATE transactions SET status = 'dikirim' WHERE status = 'sedang_dikirim'");
        DB::statement("UPDATE transactions SET status = 'selesai' WHERE status = 'completed'");
        DB::statement("UPDATE transactions SET status = 'diproses' WHERE status = 'sedang_diproses'");

        // Change the enum to only include the required statuses
        DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'menunggu_konfirmasi', 'diproses', 'sedang_diproses', 'sedang_dikirim', 'paid', 'failed', 'cancelled', 'expired', 'completed') DEFAULT 'pending'");
    }
};
