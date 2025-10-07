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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('program_id')->constrained('programs');
            $table->unsignedBigInteger('amount');
            $table->string('frequency')->default('monthly'); // misal: 'monthly', 'yearly'
            $table->string('midtrans_token_id'); // Untuk menyimpan token kartu kredit
            $table->timestamp('next_charge_date'); // Tanggal penagihan berikutnya
            $table->timestamp('ended_at')->nullable(); // Jika donatur berhenti langganan
            $table->string('status')->default('active'); // misal: 'active', 'paused', 'cancelled'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
