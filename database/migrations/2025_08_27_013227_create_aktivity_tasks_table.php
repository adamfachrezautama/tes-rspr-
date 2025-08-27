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
        Schema::create('aktivity_tasks', function (Blueprint $table) {
            $table->id();
              $table->foreignId('no_reg')
                ->constrained('daftars')
                ->nullOnDelete()->lenght(20);
            $table->string('activity')->lenght(100);
            $table->enum('status',['pending','in_progress','done'])->default('pending');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai')->nullable();
            $table->string('petugas')->lenght(100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivity_tasks');
    }
};
