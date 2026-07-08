<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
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
                'supported_modules' => json_encode(['hotel', 'restaurant', 'bar', 'banquet', 'resort']),
                'is_active' => true,
            ],
            [
                'name' => 'Luxury Theme',
                'slug' => 'luxury',
                'thumbnail_url' => 'assets/templates/luxury/thumbnail.jpg',
                'preview_url' => 'https://luxury.pixelgohms.com',
                'category' => 'Premium',
                'tags' => 'elegant,premium',
                'supported_modules' => json_encode(['hotel', 'restaurant', 'bar', 'banquet', 'resort']),
                'is_active' => true,
            ],
            [
                'name' => 'Modern Business',
                'slug' => 'modern',
                'thumbnail_url' => 'assets/templates/modern/thumbnail.jpg',
                'preview_url' => 'https://modern.pixelgohms.com',
                'category' => 'Business',
                'tags' => 'modern,professional,multi-business',
                'supported_modules' => json_encode(['hotel', 'restaurant', 'bar', 'banquet', 'resort']),
                'is_active' => true,
            ],
            [
                'name' => 'Restaurant Pro',
                'slug' => 'restaurant_pro',
                'thumbnail_url' => 'assets/templates/restaurant_pro/thumbnail.jpg',
                'preview_url' => 'https://restaurant.pixelgohms.com',
                'category' => 'Restaurant',
                'tags' => 'restaurant,food,dining',
                'supported_modules' => json_encode(['restaurant', 'bar']),
                'is_active' => true,
            ],
            [
                'name' => 'Banquet & Events',
                'slug' => 'banquet_events',
                'thumbnail_url' => 'assets/templates/banquet/thumbnail.jpg',
                'preview_url' => 'https://banquet.pixelgohms.com',
                'category' => 'Events',
                'tags' => 'banquet,events,weddings',
                'supported_modules' => json_encode(['banquet', 'resort']),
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
