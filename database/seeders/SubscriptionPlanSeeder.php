<?php

namespace Database\Seeders;

use App\Models\Platform;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        // Basic Plan - Limited platforms
        $basicPlan = SubscriptionPlan::create([
            'name' => 'Basic',
            'name_ar' => 'أساسي',
            'description' => 'Basic plan with limited platforms',
            'description_ar' => 'خطة أساسية مع منصات محدودة',
            'post_limit' => 10,
            'price' => 9.99,
            'is_active' => true,
        ]);

        // Basic plan gets: Facebook, Twitter, Instagram
        $basicPlatforms = Platform::whereIn('slug', ['facebook', 'twitter', 'instagram'])->get();
        $basicPlan->platforms()->attach($basicPlatforms->pluck('id'));

        // Medium Plan - More platforms
        $mediumPlan = SubscriptionPlan::create([
            'name' => 'Medium',
            'name_ar' => 'متوسط',
            'description' => 'Medium plan with more platforms',
            'description_ar' => 'خطة متوسطة مع المزيد من المنصات',
            'post_limit' => 10,
            'price' => 19.99,
            'is_active' => true,
        ]);

        // Medium plan gets: Facebook, Twitter, Instagram, LinkedIn, Pinterest
        $mediumPlatforms = Platform::whereIn('slug', ['facebook', 'twitter', 'instagram', 'linkedin', 'pinterest'])->get();
        $mediumPlan->platforms()->attach($mediumPlatforms->pluck('id'));

        // Advanced Plan - All platforms
        $advancedPlan = SubscriptionPlan::create([
            'name' => 'Advanced',
            'name_ar' => 'متقدم',
            'description' => 'Advanced plan with all platforms',
            'description_ar' => 'خطة متقدمة مع جميع المنصات',
            'post_limit' => 10,
            'price' => 39.99,
            'is_active' => true,
        ]);

        // Advanced plan gets all platforms
        $allPlatforms = Platform::all();
        $advancedPlan->platforms()->attach($allPlatforms->pluck('id'));
    }
}
