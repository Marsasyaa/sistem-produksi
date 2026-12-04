<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();

            // Barang yang mengalami transaksi
            $table->foreignId('raw_material_id')
                ->nullable()
                ->constrained('raw_materials')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->restrictOnDelete();

            // Jenis transaksi
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);

            // Jumlah barang
            $table->decimal('jumlah', 15, 2);

            // Tanggal transaksi
            $table->date('tanggal_transaksi');

            // Keterangan transaksi
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
