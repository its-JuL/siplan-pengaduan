<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_updates', function (Blueprint $table) {
            $table->id();

            // Riwayat ikut terhapus bila pengaduannya dihapus.
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnDelete();

            // Pengguna yang melakukan pembaruan. Akun yang memiliki riwayat tidak boleh dihapus
            // agar jejak audit tetap utuh.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            $table->string('previous_status', 30)->nullable(); // NULL untuk catatan pertama (pengajuan)
            $table->string('new_status', 30);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['complaint_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_updates');
    }
};
