<?php

namespace Database\Seeders;

use App\Models\ServicePage;
use App\Models\ServicePageSection;
use App\Support\MonthlySeoKodrankContent;
use Illuminate\Database\Seeder;

/**
 * Rebuilds /monthly-seo-services from the kodrank.html layout.
 * Content lives in service_page_sections JSON, so no schema change is required.
 *
 * php artisan db:seed --class=MonthlySeoKodrankSeeder
 */
class MonthlySeoKodrankSeeder extends Seeder
{
    public function run(): void
    {
        $parent = ServicePage::query()->where('slug', 'digital-marketing-services')->first();

        $page = ServicePage::query()->updateOrCreate(
            ['slug' => 'monthly-seo-services'],
            [
                'parent_id' => $parent?->id,
                'name' => 'Monthly SEO Services',
                'is_active' => true,
                'sort_order' => 6,
                'seo' => [
                    'theme' => 'monthly-seo',
                    'css' => 'css/monthly-kodrank.css',
                    'extra_css' => '',
                    'hide_from_nav' => true,
                    'seo_title' => 'Monthly SEO Services That Compound Into Real Revenue | KodRank',
                    'seo_description' => 'KodRank monthly SEO services run search as an ongoing engine — technical fixes, content, links and reporting every month, with no lock-in contracts.',
                    'og_title' => 'Monthly SEO Services That Compound Into Real Revenue | KodRank',
                    'og_description' => 'Ongoing SEO that stacks: technical work, content, links and plain-English reporting every month. Month-to-month, no lock-in.',
                    'og_image' => '',
                    'keywords' => 'monthly SEO services, SEO retainer, ongoing SEO, monthly SEO agency, SEO management, KodRank',
                    'robots' => 'index, follow',
                    'canonical_url' => '',
                ],
            ]
        );

        $page->sections()->delete();

        foreach (MonthlySeoKodrankContent::templates() as $section) {
            ServicePageSection::query()->create([
                'service_page_id' => $page->id,
                'key' => $section['key'],
                'label' => $section['label'],
                'sort_order' => $section['sort_order'],
                'data' => $section['data'],
            ]);
        }

        ServicePage::forgetCache($page->slug);
        $this->command?->info('Monthly SEO page rebuilt with editable kodrank.html sections.');
    }
}
