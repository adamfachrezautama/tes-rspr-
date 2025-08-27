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
        Schema::create('daftars', function (Blueprint $table) {
            $table->id();
            $table->string('no_reg')->length(20)->unique();
            $table->string('kode_poli');
            $table->string('nama_poli');
            $table->date('data_kunjungan');
            $table->foreignId('no_mr')
                ->constrained('pasiens')
                ->nullOnDelete()->lenght(20);
            $table->foreignId('dokter_id')
                ->nullable()
                ->constrained('dokters')
                ->nullOnDelete();
            $table->timestamps();
             $table->enum('cara_bayar',['jkn','non_jkn']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftars');
    }
};
