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
    Schema::create('timbangans', function (Blueprint $table) {

        $table->id();

        $table->foreignId('panen_id')
              ->constrained('panens')
              ->onDelete('cascade');

        $table->decimal('berat_bruto',10,2);

        $table->decimal('berat_tara',10,2);

        $table->decimal('berat_bersih',10,2);

        $table->timestamps();
    });
} 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timbangans');
    }
};
