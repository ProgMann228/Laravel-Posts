<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        foreach ($categories as $cat) {
            Post::create([
                'title' => 'Post 1 of category ' . $cat->name,
                'content' => 'Content for category ' . $cat->name,
                'category_id' => $cat->id,
                'published_at' => now(),
            ]);
            Post::create([
                'title' => 'Post 2 of category ' . $cat->name,
                'content' => 'Content for category ' . $cat->name,
                'category_id' => $cat->id,
                'published_at' => now(),
            ]);
        }
    }
}
