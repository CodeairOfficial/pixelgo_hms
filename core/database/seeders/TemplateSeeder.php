<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $templates = [
            [
                'name' => 'Basic Theme',
                'slug' => 'basic',
                'thumbnail_url' => 'assets/templates/basic/thumbnail.jpg',
                'preview_url' => 'https://basic.pixelgohms.com',
                'category' => 'General',
                'tags' => 'clean,simple',
                'is_active' => true,
            ],
            [
                'name' => 'Luxury Theme',
                'slug' => 'luxury',
                'thumbnail_url' => 'assets/templates/luxury/thumbnail.jpg',
                'preview_url' => 'https://luxury.pixelgohms.com',
                'category' => 'Premium',
                'tags' => 'elegant,premium',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::firstOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }
}
