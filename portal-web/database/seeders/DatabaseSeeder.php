<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seeder awal untuk modul Portofolio Proyek Mahasiswa dengan Tag.
     */
    public function run(): void
    {
        $this->call([
            TagSeeder::class,
            StudentProjectSeeder::class,
        ]);
    }
}
