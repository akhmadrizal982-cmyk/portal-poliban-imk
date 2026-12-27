<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Laravel',
            'Tailwind CSS',
            'Alpine.js',
            'MySQL',
            'PostgreSQL',
            'IoT',
            'Python',
            'Machine Learning',
            'REST API',
            'Mobile App',
            'UI/UX',
            'BIM',
        ];

        foreach ($tags as $name) {
            $slug = Str::slug($name);

            Tag::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }
    }
}
