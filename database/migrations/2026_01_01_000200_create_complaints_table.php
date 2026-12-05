<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();

            // Pelapor pemilik pengaduan. Akun yang masih memiliki pengaduan tidak boleh dihapus.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            // Kategori tidak bisa dihapus selama masih dipakai pengaduan.
            $table->foreignId('category_id')->constrained('complaint_categories')->restrictOnDelete();

            // Petugas penanggung jawab (opsional). Jika akun petugas dihapus, kolom menjadi NULL.
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title', 150);
            $table->text('description');
            $table->string('location', 255);
            $table->date('incident_date')->nullable();
            $table->string('status', 30)->default('diajukan')->index();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
