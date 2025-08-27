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
        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('no_reg')
                ->constrained('daftars')
                ->nullOnDelete()->lenght(20);
            $table->double('total_obat');
            $table->double('total_jasa');
            $table->double('total_tagihan');
            $table->enum('status_pembayaran',['unpaid','paid','partial'])->default('unpaid');
            $table->date('tgl_billing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billings');
    }
};
