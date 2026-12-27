<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pivot project_tag untuk relasi many-to-many
     * antara student_projects dan tags.
     */
    public function up(): void
    {
        Schema::create('project_tag', function (Blueprint $table) {
            $table->foreignId('student_project_id')
                ->constrained('student_projects')
                ->cascadeOnDelete();

            $table->foreignId('tag_id')
                ->constrained('tags')
                ->cascadeOnDelete();

            // Primary key gabungan mencegah duplikasi tag yang sama pada satu proyek
            $table->primary(['student_project_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_tag');
    }
};
