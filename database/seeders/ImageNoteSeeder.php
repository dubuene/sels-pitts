<?php

namespace Database\Seeders;

use App\Models\ImageNote;
use Illuminate\Database\Seeder;

/** Pictures that are real photographs or third-party graphics, so they must not carry the AI label. */
class ImageNoteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['02.webp', '24.jpg', '34.webp'] as $file) {
            ImageNote::firstOrCreate(['file' => $file], ['ai' => false]);
        }
    }
}
