<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            
            // Siapa yang menyewa
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // Barang apa yang disewa
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            
            // Disesuaikan dengan bahasa di Seeder temanmu
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_price'); // Tambahan kolom harga total
            $table->string('status')->default('pending'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};