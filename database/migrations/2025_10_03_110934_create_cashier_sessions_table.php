<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('cashier_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Kasir yang membuka sesi
        $table->decimal('start_amount', 15, 2); // Modal awal
        $table->decimal('end_amount', 15, 2)->nullable(); // Uang fisik saat tutup
        $table->decimal('calculated_end_amount', 15, 2)->nullable(); // Uang perhitungan sistem
        $table->string('status')->default('open'); // open, closed
        $table->text('notes')->nullable(); // Catatan jika ada selisih
        $table->timestamp('closed_at')->nullable(); // Waktu tutup kasir
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_sessions');
    }
};
