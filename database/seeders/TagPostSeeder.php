<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TagPost;
use Illuminate\Database\Seeder;

final class TagPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TagPost::factory()
        ->create([
            'tag_id' => 1,
            'post_id' => 1,
        ]);
        TagPost::factory()
        ->create([
            'tag_id' => 2,
            'post_id' => 2,
        ]);
        TagPost::factory()
        ->create([
            'tag_id' => 3,
            'post_id' => 2,
        ]);
        TagPost::factory()
        ->create([
            'tag_id' => 4,
            'post_id' => 3,
        ]);
        TagPost::factory()
        ->create([
            'tag_id' => 5,
            'post_id' => 4,
        ]);
    }
}
