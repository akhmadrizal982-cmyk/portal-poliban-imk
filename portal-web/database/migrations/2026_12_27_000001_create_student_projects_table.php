<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel student_projects untuk menyimpan portofolio proyek mahasiswa.
     * Kompatibel dengan MySQL/MariaDB lokal dan PostgreSQL (Supabase).
     */
    public function up(): void
    {
        Schema::create('student_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('student_name');
            $table->text('description');
            $table->string('thumbnail')->nullable();
            $table->string('project_url')->nullable();
            $table->timestamps();

            $table->index('student_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_projects');
    }
};
