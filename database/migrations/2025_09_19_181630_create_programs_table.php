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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul program
            $table->string('slug')->unique(); // Link unik, misal: wakaf-kamar-santri
            $table->text('description'); // Deskripsi lengkap program
            $table->string('thumbnail')->nullable(); // Path/URL gambar thumbnail
            $table->unsignedBigInteger('target_amount'); // Target donasi (misal: 20000000)
            $table->unsignedBigInteger('collected_amount')->default(0); // Dana terkumpul, default 0
            $table->date('end_date'); // Batas waktu program
            $table->enum('status', ['active', 'finished', 'closed'])->default('active'); // Status program
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
