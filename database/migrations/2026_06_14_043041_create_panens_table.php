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
    Schema::create('panens', function (Blueprint $table) {
        $table->id();

        $table->string('no_transaksi');

        $table->foreignId('petani_id')
              ->constrained('petanis')
              ->onDelete('cascade');

        $table->date('tanggal');

        $table->decimal('berat',10,2);

        $table->decimal('harga_perkg',10,2);

        $table->decimal('total_bayar',15,2);

        $table->enum('status',[
            'Diterima',
            'Pending'
        ])->default('Diterima');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panens');
    }
};
