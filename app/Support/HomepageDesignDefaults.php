<?php

namespace App\Support;

use App\Models\CmsSection;

class HomepageDesignDefaults
{
    /**
     * Extra CMS fields for the redesigned homepage.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function patches(): array
    {
        return [
            'hero' => [
                'background_image' => 'media/home/kr-hero-bg.png',
                'background_image_alt' => 'KodRank web development and SEO services',
                'video_url' => '',
                'video_poster' => '',
                'video_alt' => 'KodRank web development and SEO services background video',
                'title_html' => 'Web Development and<br class="hero-br">SEO Services That Make<br class="hero-br">Your Site<br class="hero-br"><span>Rank the Day it <br class="hero-br-desktop">Launches.</span>',
            ],
            'problem' => [
                'title_html' => 'You paid for a website.<br>Then found out it can\'t<br>be found.',
                'illustration_image' => 'media/home/kr-search-illust.png',
                'illustration_image_alt' => 'Google search showing no results for your website',
                'statement_icon_image' => '',
                'cards' => [
                    ['icon_image' => '', 'icon_image_alt' => 'Beautiful but buried site'],
                    ['icon_image' => '', 'icon_image_alt' => 'The second invoice'],
                    ['icon_image' => '', 'icon_image_alt' => 'The blame game'],
                ],
            ],
            'process' => [
                'title_html' => 'Our web development and SEO<br>services start with research,<br><span>not a template.</span>',
                'steps' => [
                    ['title' => 'Research First', 'phase' => 'PHASE 01', 'step_label' => 'STEP 01', 'icon' => 'bi-search', 'art_image' => '', 'art_image_alt' => 'Research illustration'],
                    ['title' => 'Architect for Search', 'phase' => 'PHASE 02', 'step_label' => 'STEP 02', 'icon' => 'bi-code-slash', 'art_image' => '', 'art_image_alt' => 'Architecture illustration'],
                    ['title' => 'Build It Right', 'phase' => 'PHASE 03', 'step_label' => 'STEP 03', 'icon' => 'bi-gear', 'art_image' => '', 'art_image_alt' => 'Build illustration'],
                    ['title' => 'Launch Ready to Rank', 'phase' => 'PHASE 04', 'step_label' => 'STEP 04', 'icon' => 'bi-rocket-takeoff', 'art_image' => '', 'art_image_alt' => 'Launch illustration'],
                ],
            ],
            'get' => [
                'title_html' => 'What you actually get —<br>no add-ons, no<br>asterisks.',
                'cards' => [
                    ['icon' => 'bi-code-slash', 'art_image' => 'media/home/kr-pkg-laptop.png', 'art_image_alt' => 'Laptop showing code'],
                    ['icon' => 'bi-search', 'art_image' => 'media/home/kr-pkg-seo.png', 'art_image_alt' => 'Search chart with magnifying glass'],
                    ['icon' => 'bi-file-earmark-text', 'art_image' => 'media/home/kr-pkg-content.png', 'art_image_alt' => 'Document and pencil'],
                    ['icon' => 'bi-graph-up-arrow', 'art_image' => 'media/home/kr-pkg-target.png', 'art_image_alt' => 'Target with arrow'],
                ],
            ],
            'services' => [
                'title' => 'Web development and SEO services, individually or all at once',
                'ai_cta_text' => 'View All Optimization Services',
                'ai_cta_url' => '/aeo-services',
                'groups' => [
                    [
                        'icon' => 'bi-code-slash',
                        'cta_text' => 'View All Web dev Services',
                        'cta_url' => '/web-design-and-development-services',
                        'items' => [
                            ['image' => 'media/home/kr-svc-web.png', 'image_alt' => 'Custom website development', 'icon' => 'bi-window', 'art_icon' => 'bi-laptop'],
                            ['image' => '', 'image_alt' => 'E-commerce development', 'icon' => 'bi-bag', 'art_icon' => 'bi-bag-check'],
                            ['image' => '', 'image_alt' => 'Website redesign and migration', 'icon' => 'bi-arrow-repeat', 'art_icon' => 'bi-phone'],
                        ],
                    ],
                    [
                        'icon' => 'bi-search',
                        'cta_text' => 'View All SEO Services',
                        'cta_url' => '/digital-marketing-services',
                        'items' => [
                            ['image' => '', 'image_alt' => 'Technical SEO', 'icon' => 'bi-window', 'art_icon' => 'bi-gear'],
                            ['image' => '', 'image_alt' => 'On-page SEO', 'icon' => 'bi-file-earmark-text', 'art_icon' => 'bi-file-earmark-text'],
                            ['image' => '', 'image_alt' => 'Monthly SEO', 'icon' => 'bi-calendar3', 'art_icon' => 'bi-calendar3'],
                            ['image' => 'media/home/kr-svc-seo.png', 'image_alt' => 'SaaS SEO services', 'icon' => 'bi-bar-chart', 'art_icon' => 'bi-graph-up-arrow'],
                            ['image' => '', 'image_alt' => 'Healthcare SEO', 'icon' => 'bi-heart-pulse', 'art_icon' => 'bi-activity'],
                            ['image' => '', 'image_alt' => 'Guest posting', 'icon' => 'bi-link-45deg', 'art_icon' => 'bi-link'],
                        ],
                    ],
                    [
                        'icon' => 'bi-stars',
                        'cta_text' => 'View All Optimization Services',
                        'cta_url' => '/aeo-services',
                        'items' => [
                            ['image' => 'media/home/kr-svc-aeo.png', 'image_alt' => 'AEO services', 'icon' => 'bi-chat-square-quote'],
                            ['image' => '', 'image_alt' => 'GEO services', 'icon' => 'bi-globe2'],
                        ],
                    ],
                ],
            ],
            'difference' => [
                'title_html' => 'Two teams, two invoices, one headache — or one build that <em>just works.</em>',
                'chart_label' => 'Organic visibility from launch day',
                'chart_image' => '',
                'chart_image_alt' => 'Chart comparing organic visibility from launch day',
                'chart_day_label' => 'DAY 1',
                'chart_day_text' => 'Indexed, structured, ranking',
                'chart_later_label' => 'MONTHS 1–5',
                'chart_later_text' => 'Second agency undoing the build',
                'legend_solid' => 'Built with SEO in the same sprint',
                'legend_dash' => 'SEO retrofitted after launch',
            ],
            'industries' => [
                'items' => [
                    ['icon' => 'bi-heart-pulse', 'icon_image' => ''],
                    ['icon' => 'bi-bag', 'icon_image' => ''],
                    ['icon' => 'bi-house', 'icon_image' => ''],
                    ['icon' => 'bi-bank', 'icon_image' => ''],
                    ['icon' => 'bi-cpu', 'icon_image' => ''],
                    ['icon' => 'bi-mortarboard', 'icon_image' => ''],
                    ['icon' => 'bi-luggage', 'icon_image' => ''],
                    ['icon' => 'bi-car-front', 'icon_image' => ''],
                    ['icon' => 'bi-cart3', 'icon_image' => ''],
                    ['icon' => 'bi-cup-hot', 'icon_image' => ''],
                    ['icon' => 'bi-handbag', 'icon_image' => ''],
                    ['icon' => 'bi-building-gear', 'icon_image' => ''],
                    ['icon' => 'bi-play-btn', 'icon_image' => ''],
                    ['icon' => 'bi-heart', 'icon_image' => ''],
                    ['icon' => 'bi-briefcase', 'icon_image' => ''],
                ],
            ],
            'work' => [
                'title_html' => 'Sites that were found, not just <em>admired.</em>',
                'cases' => [
                    ['icon' => 'bi-code-slash', 'cta_text' => 'View Case Study', 'url' => '/results'],
                    ['icon' => 'bi-search', 'cta_text' => 'View Case Study', 'url' => '/results'],
                    ['icon' => 'bi-house', 'cta_text' => 'View Case Study', 'url' => '/results'],
                ],
            ],
            'tech' => [
                'columns' => [
                    ['icon' => 'bi-code-slash', 'art_image' => 'media/home/kr-tech-build.png', 'art_image_alt' => 'Laptop showing code on a glowing pedestal'],
                    ['icon' => 'bi-layers', 'art_image' => 'media/home/kr-tech-platforms.png', 'art_image_alt' => 'Shopify, WordPress and Contentful on a podium'],
                    ['icon' => 'bi-graph-up', 'art_image' => 'media/home/kr-tech-search.png', 'art_image_alt' => 'Search analytics chart with rising arrow'],
                ],
            ],
            'stats' => [
                'items' => [
                    ['icon' => 'bi-people-fill', 'icon_image' => ''],
                    ['icon' => 'bi-star-fill', 'icon_image' => ''],
                    ['icon' => 'bi-bullseye', 'icon_image' => ''],
                    ['icon' => 'bi-bar-chart-line', 'icon_image' => ''],
                ],
            ],
            'testimonials' => [
                'items' => [
                    ['avatar_image' => '', 'avatar_image_alt' => 'Chris Kind', 'stars' => '★★★★★'],
                    ['avatar_image' => '', 'avatar_image_alt' => 'Vladimir Evtodienko', 'stars' => '★★★★★'],
                    ['avatar_image' => '', 'avatar_image_alt' => 'Vaibhav Awasthi', 'stars' => '★★★★★'],
                ],
            ],
            'faq' => [
                'title_html' => '<span class="kr-faq-desk">The questions you’re right to ask.</span><span class="kr-faq-mob">The question you’re<br><em>right to ask</em></span>',
            ],
            'band' => [
                'title_html' => 'See exactly why your site isn’t ranking — <em>free.</em>',
                'items' => [
                    ['icon' => 'bi-search', 'icon_image' => ''],
                    ['icon' => 'bi-bar-chart', 'icon_image' => ''],
                    ['icon' => 'bi-code-slash', 'icon_image' => ''],
                    ['icon' => 'bi-chat-dots', 'icon_image' => ''],
                ],
            ],
            'contact' => [
                'title_html' => 'Let’s Connect With Our <em>Experts.</em>',
                'info_title' => 'Contact info',
                'form_lede' => 'Fill out the form below and our team will get back to you shortly.',
                'name_placeholder' => 'Full Name',
                'email_placeholder' => 'Email',
                'phone_placeholder' => 'Number',
                'country_placeholder' => 'Country',
                'message_placeholder' => 'Describe Your Project Need.',
            ],
            'footer' => [
                'contact_title' => 'Contact',
                'terms_text' => 'Terms & Conditions',
                'privacy_text' => 'Privacy Policy',
                'contact_link_text' => 'Contact Us',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function mergeSection(string $key, array $data, bool $fillEmptyImages = false): array
    {
        $patch = self::patches()[$key] ?? null;
        if (! is_array($patch)) {
            return $data;
        }

        return self::mergeMissing($data, $patch, $fillEmptyImages);
    }

    public static function mergeIntoDatabase(bool $fillEmptyImages = false): void
    {
        foreach (self::patches() as $key => $patch) {
            $section = CmsSection::query()->where('key', $key)->first();
            if (! $section) {
                continue;
            }
            $data = is_array($section->data) ? $section->data : [];
            $merged = self::mergeMissing($data, $patch, $fillEmptyImages);
            if ($merged !== $data) {
                $section->update(['data' => $merged]);
            }
        }

        self::cleanupDatabase();

        CmsSection::forgetCache();
    }

    public static function cleanupDatabase(): void
    {
        foreach (['hero', 'problem', 'process', 'get', 'services', 'difference', 'work', 'faq', 'band', 'contact'] as $key) {
            $section = CmsSection::query()->where('key', $key)->first();
            if (! $section) {
                continue;
            }
            $data = is_array($section->data) ? $section->data : [];
            $clean = self::cleanupSection($key, $data);
            if ($clean !== $data) {
                $section->update(['data' => $clean]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function cleanupSection(string $key, array $data): array
    {
        if ($key === 'get' && (($data['title_html'] ?? '') === 'What you actually get — no add-ons, no asterisks.' || ($data['title_html'] ?? '') === '')) {
            $data['title_html'] = 'What you actually get —<br>no add-ons, no<br>asterisks.';
        }

        if ($key === 'process') {
            $oldHeadings = [
                'Our web development and SEO services start with research, <span>not a template.</span>',
                'Our web development and SEO<br>services start with research, not a<br><span>template.</span>',
            ];
            if (in_array(($data['title_html'] ?? ''), $oldHeadings, true) || ($data['title_html'] ?? '') === '') {
                $data['title_html'] = 'Our web development and SEO<br>services start with research,<br><span>not a template.</span>';
            }
            $titleMap = [
                'Research first' => 'Research First',
                'Architect for search' => 'Architect for Search',
                'Build it right' => 'Build It Right',
                'Launch ready to rank' => 'Launch Ready to Rank',
            ];
            foreach ($data['steps'] ?? [] as $i => $step) {
                if (! is_array($step)) {
                    continue;
                }
                $current = (string) ($step['title'] ?? '');
                if (isset($titleMap[$current])) {
                    $data['steps'][$i]['title'] = $titleMap[$current];
                }
            }
        }

        if ($key === 'services' && in_array(($data['title'] ?? ''), [
            'Web Development & SEO Services — Choose What You Need or Get Everything Done at Once.',
            'Web development and SEO services, à la carte or all at once.',
            '',
        ], true)) {
            $data['title'] = 'Web development and SEO services, individually or all at once';
        }

        foreach (['cards', 'steps', 'items', 'groups', 'cases', 'columns'] as $listKey) {
            if (! isset($data[$listKey]) || ! is_array($data[$listKey])) {
                continue;
            }
            foreach ($data[$listKey] as $i => $item) {
                if (! is_array($item)) {
                    continue;
                }
                if (isset($item['items']) && is_array($item['items'])) {
                    foreach ($item['items'] as $j => $nested) {
                        if (is_array($nested)) {
                            $data[$listKey][$i]['items'][$j] = self::cleanupItem($nested);
                        }
                    }
                }
                $data[$listKey][$i] = self::cleanupItem($data[$listKey][$i]);
            }
        }

        return self::orderHeadingFirst($data);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private static function cleanupItem(array $item): array
    {
        if (array_key_exists('art_image', $item) && trim((string) ($item['icon_image'] ?? '')) === '') {
            unset($item['icon_image'], $item['icon_image_alt']);
        }

        return $item;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function orderHeadingFirst(array $data): array
    {
        if (! isset($data['title_html'])) {
            return $data;
        }

        $ordered = [];
        foreach (['eyebrow', 'title_html'] as $first) {
            if (array_key_exists($first, $data)) {
                $ordered[$first] = $data[$first];
            }
        }
        foreach ($data as $key => $value) {
            if (! array_key_exists($key, $ordered)) {
                $ordered[$key] = $value;
            }
        }

        return $ordered;
    }

    /**
     * @param  array<string, mixed>  $current
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    public static function mergeMissing(array $current, array $defaults, bool $fillEmptyImages = false): array
    {
        foreach ($defaults as $key => $value) {
            if (! array_key_exists($key, $current)) {
                $current[$key] = $value;
                continue;
            }

            if (is_array($value) && is_array($current[$key])) {
                if (self::isList($value)) {
                    foreach ($value as $i => $item) {
                        if (! array_key_exists($i, $current[$key])) {
                            $current[$key][$i] = $item;
                            continue;
                        }
                        if (is_array($item) && is_array($current[$key][$i])) {
                            $current[$key][$i] = self::mergeMissing($current[$key][$i], $item, $fillEmptyImages);
                        }
                    }
                } else {
                    $current[$key] = self::mergeMissing($current[$key], $value, $fillEmptyImages);
                }
                continue;
            }

            if (
                $fillEmptyImages
                && is_string($key)
                && str_contains(strtolower((string) $key), 'image')
                && trim((string) $current[$key]) === ''
                && trim((string) $value) !== ''
            ) {
                $current[$key] = $value;
            }
        }

        return $current;
    }

    private static function isList(array $array): bool
    {
        return $array === [] || array_keys($array) === range(0, count($array) - 1);
    }
}
