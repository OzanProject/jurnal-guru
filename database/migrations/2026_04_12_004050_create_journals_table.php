<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->date('date'); // Tanggal mengajar
            $table->string('topic'); // Materi/Capaian Pembelajaran
            $table->text('notes')->nullable(); // Catatan khusus kelas
            $table->integer('student_present')->default(0); // Jumlah siswa hadir
            $table->integer('student_absent')->default(0); // Jumlah siswa absen/sakit/izin
            $table->string('attachment')->nullable(); // Foto bukti (opsional)
            $table->enum('status', ['Draft', 'Submitted', 'Reviewed'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
