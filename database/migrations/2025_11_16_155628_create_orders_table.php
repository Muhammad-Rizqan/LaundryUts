<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kostumer_id')->constrained('kostumers')->onDelete('cascade');
            $table->decimal('berat', 8, 2);
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['baru', 'diproses', 'selesai', 'diambil'])->default('baru');
            $table->date('tanggal_penjemputan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};