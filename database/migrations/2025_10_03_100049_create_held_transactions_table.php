<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('held_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Kasir yang menahan
            $table->string('reference_note')->nullable(); // Catatan referensi, misal: "Bapak Baju Merah"
            $table->json('cart_data'); // Menyimpan seluruh data keranjang dalam format JSON
            $table->decimal('discount', 10, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('held_transactions');
    }
};