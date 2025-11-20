<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Produk
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->integer('stock');
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // Path gambar
            $table->timestamps();
        });

        // 2. Tabel Order (Transaksi)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name'); // Pembeli tanpa login (Guest)
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['unpaid', 'paid', 'completed', 'cancelled'])->default('unpaid');
            $table->string('snap_token')->nullable(); // Token Midtrans
            $table->timestamps();
        });

        // 3. Tabel Order Items (Detail Produk yang dibeli)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->integer('price_at_purchase'); // Harga saat dibeli
            $table->timestamps();
        });

        // 4. Tabel Log Aktivitas (Untuk Admin)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('action'); // Contoh: "TAMBAH_PRODUK"
            $table->text('description'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};