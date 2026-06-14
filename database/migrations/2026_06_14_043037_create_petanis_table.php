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
    Schema::create('petanis', function (Blueprint $table) {
        $table->id();
        $table->string('kode_petani')->unique();
        $table->string('nama_petani');
        $table->text('alamat');
        $table->string('telepon');
        $table->string('desa');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petanis');
    }
};
