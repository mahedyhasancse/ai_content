<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = [
            ['name' => 'Facebook', 'name_ar' => 'فيسبوك', 'slug' => 'facebook', 'icon' => 'fab fa-facebook'],
            ['name' => 'Twitter (X)', 'name_ar' => 'تويتر (X)', 'slug' => 'twitter', 'icon' => 'fab fa-twitter'],
            ['name' => 'Instagram', 'name_ar' => 'إنستغرام', 'slug' => 'instagram', 'icon' => 'fab fa-instagram'],
            ['name' => 'LinkedIn', 'name_ar' => 'لينكد إن', 'slug' => 'linkedin', 'icon' => 'fab fa-linkedin'],
            ['name' => 'Snapchat', 'name_ar' => 'سناب شات', 'slug' => 'snapchat', 'icon' => 'fab fa-snapchat'],
            ['name' => 'Pinterest', 'name_ar' => 'بينتريست', 'slug' => 'pinterest', 'icon' => 'fab fa-pinterest'],
            ['name' => 'TikTok', 'name_ar' => 'تيك توك', 'slug' => 'tiktok', 'icon' => 'fab fa-tiktok'],
            ['name' => 'Mastodon', 'name_ar' => 'ماستودون', 'slug' => 'mastodon', 'icon' => 'fab fa-mastodon'],
            ['name' => 'Reddit', 'name_ar' => 'ريديت', 'slug' => 'reddit', 'icon' => 'fab fa-reddit'],
            ['name' => 'Tumblr', 'name_ar' => 'تمبلر', 'slug' => 'tumblr', 'icon' => 'fab fa-tumblr'],
        ];

        foreach ($platforms as $platform) {
            Platform::create($platform);
        }
    }
}
