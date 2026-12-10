<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Novel',
                'description' => 'Text-based fictional stories and novels.',
            ],
            [
                'name' => 'Manga',
                'description' => 'Japanese comics and graphic storytelling.',
            ],
            [
                'name' => 'Manhwa',
                'description' => 'Korean comics and graphic storytelling.',
            ],
            [
                'name' => 'Manhua',
                'description' => 'Chinese comics and graphic storytelling.',
            ],
            [
                'name' => 'Short Story',
                'description' => 'Short-form creative storytelling.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
