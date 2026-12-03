<?php

namespace Database\Seeders;

use App\Models\ServicePage;
use App\Models\ServicePageSection;
use Illuminate\Database\Seeder;

/**
 * Sets only the monthly SEO hero dashboard image.
 * Does not delete sections or change any other copy.
 *
 * php artisan db:seed --class=MonthlySeoHeroDashboardSeeder
 */
class MonthlySeoHeroDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $page = ServicePage::query()->where('slug', 'monthly-seo-services')->first();
        if (! $page) {
            $this->command?->error('monthly-seo-services page was not found.');

            return;
        }

        $section = ServicePageSection::query()
            ->where('service_page_id', $page->id)
            ->where('key', 'hero')
            ->first();

        if (! $section) {
            $this->command?->error('Hero section was not found.');

            return;
        }

        $data = is_array($section->data) ? $section->data : [];
        $data['visual_image'] = 'images/monthly-seo/hero-dashboard.png';
        $section->data = $data;
        $section->save();

        ServicePage::forgetCache($page->slug);
        $this->command?->info('Monthly SEO hero dashboard image is set and editable in admin.');
    }
}
