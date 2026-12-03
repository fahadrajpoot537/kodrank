<?php

namespace App\Support;

/**
 * Admin-editable copy for the Monthly SEO page (layout from public/kodrank.html).
 *
 * @phpstan-type Section array{key:string,label:string,sort_order:int,data:array<string,mixed>}
 */
class MonthlySeoKodrankContent
{
    public static function url(mixed $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    public static function icon(mixed $value, string $fallback): string
    {
        $known = ['trend-up', 'trend-down', 'key', 'eye', 'clock', 'doc', 'flat', 'alert', 'gear', 'pen', 'link', 'chart', 'search', 'check', 'refresh', 'target', 'tag', 'user'];
        $name = is_string($value) ? trim($value) : '';

        return in_array($name, $known, true) ? $name : $fallback;
    }

    /**
     * @return list<Section>
     */
    public static function templates(): array
    {
        return [
            self::section('hero', 'Hero', 0, [
                'eyebrow' => 'Monthly SEO Services',
                'eyebrow_accent' => 'Compound Growth',
                'title_html' => 'Monthly SEO Services That Compound Into<br><span class="mk-grad">Real Revenue</span>',
                'lede' => 'One-off SEO fixes fade fast. Rankings slip, traffic flattens, and you\'re back to square one. We run search as an ongoing engine — so every month your site climbs higher, loads faster, and gets harder for competitors to overtake.',
                'cta_text' => 'Get My Free SEO Plan',
                'cta_url' => '#contact',
                'note' => 'No lock-in contracts',
                'visual_image' => 'images/monthly-seo/hero-dashboard.png',
                'score_label' => 'Technical SEO Score',
                'score_value' => '98/100',
                'dash_title' => 'clientdomain.com · Live GSC & Revenue',
                'live_label' => 'Live',
                'kpis' => [
                    ['label' => 'Organic Traffic', 'value' => '+187%', 'note' => '↑ 68.2k visits/mo', 'highlight' => ''],
                    ['label' => 'Page 1 Keywords', 'value' => '340+', 'note' => '↑ +84 newly won', 'highlight' => ''],
                    ['label' => 'Monthly SEO Rev', 'value' => '$148,250', 'note' => '↑ +242% ROI', 'highlight' => '1'],
                ],
                'bars' => [
                    ['height' => '28'],
                    ['height' => '38'],
                    ['height' => '52'],
                    ['height' => '68'],
                    ['height' => '82'],
                    ['height' => '98'],
                ],
                'growth_label' => 'Compounding Growth',
                'growth_value' => 'Active',
            ]),
            self::section('stats', 'Stats bar', 1, [
                'items' => [
                    ['icon_image' => '', 'icon' => 'trend-up', 'value' => '+187%', 'label' => 'Avg organic traffic in 6 months'],
                    ['icon_image' => '', 'icon' => 'key', 'value' => '340+', 'label' => 'Keywords ranked page one'],
                    ['icon_image' => '', 'icon' => 'eye', 'value' => '8.6M+', 'label' => 'Impressions driven for clients'],
                    ['icon_image' => '', 'icon' => 'clock', 'value' => '90 days', 'label' => 'To first measurable wins'],
                ],
            ]),
            self::section('why', 'Why ongoing SEO', 2, [
                'eyebrow' => 'Why ongoing SEO wins',
                'title' => 'Why Monthly SEO Services Beat One-and-Done Projects',
                'title_lock' => 'Beat One-and-Done Projects',
                'title_em' => 'Beat One-and-Done',
                'body_hit' => 'you pay once, then watch the results drain away.',
                'body_2_hit' => 'rankings hold, traffic keeps climbing, and SEO turns into your most predictable growth channel.',
                'art_image' => '',
                'body' => 'Search engines don\'t sit still, and neither do your competitors. A single audit fixes today\'s problems, then Google ships an update, a rival publishes a better page, and your hard-won rankings quietly erode. That\'s the trap of project-based SEO — you pay once, then watch the results drain away.',
                'body_2' => 'Our monthly SEO services treat search like the long game it actually is. Every month we ship real work — technical fixes, fresh content, new links, sharper targeting — and measure exactly what moved. Progress stacks instead of resetting. That\'s how rankings hold, traffic keeps climbing, and SEO turns into your most predictable growth channel.',
                'card_label' => 'Every single month',
                'card_badge' => 'Active Subscriber',
                'card_title' => 'What lands in your account',
                'items' => [
                    ['icon_image' => '', 'icon' => 'gear', 'title' => 'Technical fixes shipped, not just flagged', 'detail' => 'Core web vitals, indexing, schema & speed', 'tag' => 'Shipped each month'],
                    ['icon_image' => '', 'icon' => 'pen', 'title' => 'New, search-ready content published', 'detail' => 'Human-written pages built to convert', 'tag' => 'Content live'],
                    ['icon_image' => '', 'icon' => 'link', 'title' => 'Quality backlinks from relevant sites', 'detail' => 'Clean, lasting authority', 'tag' => 'Authority up'],
                    ['icon_image' => '', 'icon' => 'chart', 'title' => 'A plain-English report on what changed', 'detail' => 'Rankings, traffic, leads & revenue', 'tag' => 'Report sent'],
                ],
                'footer' => '100% Execution Guarantee',
                'footer_note' => 'Real work shipped by your strategist',
                'footer_aside' => 'Every month',
            ]),
            self::section('familiar', 'Sound familiar', 3, [
                'eyebrow' => 'Sound familiar?',
                'title' => 'You\'ve Probably Been Burned<br>by One of These',
                'lede' => 'Most businesses don\'t quit SEO because it doesn\'t work. They quit because previous agencies made these four costly mistakes.',
                'cards' => [
                    ['icon_image' => '', 'icon' => 'trend-down', 'num' => '01', 'title' => 'Rankings that slipped', 'body' => 'You paid for an audit, saw a bump, then watched positions fade month after month with nobody keeping them up.'],
                    ['icon_image' => '', 'icon' => 'doc', 'num' => '02', 'title' => 'Reports you can\'t read', 'body' => 'Your last agency sent charts full of jargon but never a straight answer on what they did or what it earned you.'],
                    ['icon_image' => '', 'icon' => 'flat', 'num' => '03', 'title' => 'Traffic that plateaued', 'body' => 'The basics are handled, yet growth stalled. You\'re stuck on same keywords while competitors quietly pull ahead.'],
                    ['icon_image' => '', 'icon' => 'alert', 'num' => '04', 'title' => 'Cheap SEO that backfired', 'body' => 'A bargain package promised page one in weeks, then buried you with spammy links and results that never showed.'],
                ],
            ]),
            self::section('included', 'What\'s inside', 4, [
                'eyebrow' => 'What\'s inside',
                'title' => 'What Your Monthly SEO Services Include',
                'lede' => 'No vague retainers or mystery hours. Every month covers the full stack of work that actually moves rankings — planned around your goals, not a copy-paste checklist.',
                'check_image' => '',
                'cta_text' => 'See All Features',
                'cta_url' => '#pricing',
                'cards' => [
                    ['icon_image' => '', 'icon' => 'gear', 'title' => 'Technical SEO & Site Health', 'body' => 'We keep crawlability, indexing, Core Web Vitals, schema, and site speed in shape — the plumbing that lets everything else rank.'],
                    ['icon_image' => '', 'icon' => 'pen', 'title' => 'On-Page Optimization', 'body' => 'Titles, headings, internal links, and copy tuned to match how buyers actually search — page by page, priority pages first.'],
                    ['icon_image' => '', 'icon' => 'target', 'title' => 'Keyword Strategy & Mapping', 'body' => 'We find the terms with real buying intent, map them to the right pages, and expand reach into keywords worth winning.'],
                    ['icon_image' => '', 'icon' => 'link', 'title' => 'Link Building & Authority', 'body' => 'Real backlinks from relevant sites through outreach and digital PR — the clean, lasting kind that lifts your whole domain.'],
                    ['icon_image' => '', 'icon' => 'doc', 'title' => 'Content Creation', 'body' => 'Human-written service pages, guides, and blog posts built to rank and convert — no thin, AI-spun filler on your site.'],
                    ['icon_image' => '', 'icon' => 'chart', 'title' => 'Reporting & ROI Tracking', 'body' => 'A clear monthly report on rankings, traffic, leads, and revenue — so you always know what shipped and what it earned.'],
                ],
            ]),
            self::section('process', 'Monthly loop', 5, [
                'title' => 'How Your Monthly SEO Program Runs',
                'lede' => 'SEO works when it\'s a cycle, not a one-time push. Each month feeds the next, so your rankings, content, and authority build on top of everything that came before.',
                'steps' => [
                    ['icon_image' => '', 'icon' => 'search', 'num' => '01', 'title' => 'Audit & Strategy', 'body' => 'We dig into your site, competitors, and search data to set the month\'s priorities where they\'ll move the needle most.'],
                    ['icon_image' => '', 'icon' => 'check', 'num' => '02', 'title' => 'Execute the Work', 'body' => 'Technical fixes, content, and link building all ship — real deliverables, not a list of things we plan to get to.'],
                    ['icon_image' => '', 'icon' => 'chart', 'num' => '03', 'title' => 'Track & Report', 'body' => 'We measure rankings, traffic, and conversions, then send a report that says plainly what changed and what it earned.'],
                    ['icon_image' => '', 'icon' => 'refresh', 'num' => '04', 'title' => 'Refine & Scale', 'body' => 'We double down on what\'s working and cut what isn\'t, so next month starts stronger than the last. Then repeat.'],
                ],
            ]),
            self::section('results', 'Results', 6, [
                'eyebrow' => 'Real results',
                'kicker' => 'Client Results',
                'title' => 'Real Search Console Data. Real<br>Client Growth.',
                'lede' => 'We don\'t show mock dashboards or stock screenshots. These are live Google Search Console reports from actual KodRank clients — the numbers Google recorded, unedited.',
                'cases' => [
                    [
                        'image' => '',
                        'image_alt' => 'Client A Search Console screenshot',
                        'spark_label' => 'Organic Clicks',
                        'spark_image' => '',
                        'shot_label' => 'Client A – Search Console screenshot',
                        'badge' => 'Google Search Console',
                        'title' => 'Client A — Industrial Equipment',
                        'body' => 'From near-zero organic presence to dominating high-intent product keywords in the industrial sector. Consistent monthly SEO services drove sustained click and impression growth across a 3-month window.',
                        'metrics' => [
                            ['value' => '60.8K', 'label' => 'Total clicks (3 mo)'],
                            ['value' => '8.63M', 'label' => 'Impressions'],
                            ['value' => '5.9', 'label' => 'Avg position'],
                        ],
                    ],
                    [
                        'image' => '',
                        'image_alt' => 'Client B Search Console screenshot',
                        'spark_label' => 'Organic Clicks',
                        'spark_image' => '',
                        'shot_label' => 'Client B – Search Console screenshot',
                        'badge' => 'Google Search Console',
                        'title' => 'Client B — Medical Instruments',
                        'body' => 'Entered a highly competitive medical niche and built consistent search visibility from scratch. Monthly SEO drove growing impressions and click momentum within a 28-day window.',
                        'metrics' => [
                            ['value' => '1.19K', 'label' => 'Clicks (28 days)'],
                            ['value' => '165K', 'label' => 'Impressions'],
                            ['value' => '6.4', 'label' => 'Avg position'],
                        ],
                    ],
                ],
            ]),
            self::section('video', 'Video review', 7, [
                'eyebrow' => 'Client video reviews',
                'title' => 'Look what our client says about us',
                'lede' => 'Real client, real camera, real results — no scripted quotes, no stock faces. This is what it looks like when monthly SEO actually works.',
                'cta_text' => 'Watch Video',
                'cta_url' => '',
                'quote' => 'I contacted KodRank to build my website and the experience exceeded my expectations. They delivered a professional website that was fully SEO optimized and technically sound from day one. I highly recommend KodRank.',
                'rating' => '5.0 rating',
                'name' => 'Christopher Angsomwine',
                'role' => 'Industrial Equipment',
                'video_url' => '',
                'video_poster' => '',
                'poster_label' => 'Client video',
            ]),
            self::section('compare', 'The difference', 8, [
                'eyebrow' => 'The difference',
                'title_html' => 'Monthly SEO Built on Results,<br><span class="mk-grad">Not Busywork</span>',
                'other_title' => 'The typical retainer',
                'other_image' => '',
                'other_items' => [
                    'Reports full of jargon, but no results',
                    'Same old playbook for every client',
                    'Locked into long contracts to keep you',
                    'Content spun by tools, links bought in bulk',
                    'No tie to leads or revenue',
                ],
                'badge' => 'KodRank Monthly SEO',
                'us_title' => 'Our monthly SEO',
                'us_image' => '',
                'us_items' => [
                    'Plain-English reports tied to real outcomes',
                    'Strategy built around your goals only',
                    'Month-to-month – we earn the renewal',
                    'Human-written content, white-hat links only',
                    'Leads and revenue tracked end to end',
                ],
            ]),
            self::section('reviews', 'Written reviews', 9, [
                'eyebrow' => 'Written reviews',
                'title' => 'What Clients Say About Our Monthly SEO',
                'lede' => 'Real feedback from real clients who trust KodRank for their search growth.',
                'items' => [
                    ['avatar_image' => '', 'initials' => 'V', 'stars' => '★★★★★', 'quote' => 'I contacted KodRank to build my website and the experience exceeded my expectations. They delivered a professional website that was fully SEO optimized and technically sound from day one. I highly recommend KodRank.', 'name' => 'Verified Client'],
                    ['avatar_image' => '', 'initials' => 'CA', 'stars' => '★★★★★', 'quote' => 'Our search traffic went from practically nothing to being the channel we rely on most. Every click is visible in Search Console — the results speak for themselves.', 'name' => 'Christopher A.'],
                    ['avatar_image' => '', 'initials' => 'SR', 'stars' => '★★★★★', 'quote' => 'We\'d been through two agencies that just sent screenshots. KodRank actually shipped work every month — our organic leads roughly doubled in a quarter and I can finally see why.', 'name' => 'Sana Riaz'],
                    ['avatar_image' => '', 'initials' => 'DK', 'stars' => '★★★★★', 'quote' => 'Our traffic had been flat for a year. Six months into their monthly SEO plan we\'re ranking for terms we never touched before — and they\'re the ones that bring in real enquiries.', 'name' => 'Danish Khan'],
                    ['avatar_image' => '', 'initials' => 'AM', 'stars' => '★★★★★', 'quote' => 'No contract, no fluff. They explained everything in language I understood and let the results keep them hired. That confidence is exactly why we\'re still working together.', 'name' => 'Ayesha Malik'],
                ],
            ]),
            self::section('pricing', 'Pricing', 10, [
                'eyebrow' => 'Transparent pricing',
                'title' => 'Monthly SEO Plans Built<br>Around Results',
                'lede' => 'No hidden fees, no bloated retainers, no guessing what you\'re paying for. Pick the plan that fits where your business is — every one includes the full-stack work that compounds, plus a clear monthly report.',
                'footnote' => 'All plans are month-to-month. No lock-in, no setup surprises. We earn the renewal every single month.',
                'check_image' => '',
                'plans' => [
                    [
                        'name' => 'Essential',
                        'price' => '$1,300',
                        'price_suffix' => '/mo',
                        'summary' => 'The right foundation for businesses ready to start growing organic search and stop relying on ads alone.',
                        'badge' => '',
                        'cta_text' => 'Get Started',
                        'cta_url' => '#contact',
                        'features' => [
                            'Full technical SEO audit & fixes',
                            'Keyword research & mapping (up to 30 keywords)',
                            'On-page optimization (up to 10 pages/mo)',
                            '4 SEO-optimized blog posts per month',
                            'Google Search Console & Analytics setup',
                            'Monthly performance report',
                            'Dedicated account manager',
                            'Competitor monitoring',
                        ],
                    ],
                    [
                        'name' => 'Growth',
                        'price' => '$1,600',
                        'price_suffix' => '/mo',
                        'summary' => 'For businesses serious about winning their niche. More content, stronger links, broader keyword coverage.',
                        'badge' => 'Most Popular',
                        'cta_text' => 'Get Started',
                        'cta_url' => '#contact',
                        'features' => [
                            'Everything in Essential',
                            'Keyword coverage up to 150 keywords',
                            'On-page optimization (up to 25 pages/mo)',
                            '8 long-form content pieces per month',
                            'High-authority Guest Posts per month',
                            'Local SEO & Google Business Profile',
                            'Advanced competitor & gap analysis',
                            'Weekly strategy calls',
                            'CRO recommendations included',
                            'Priority support (24h)',
                        ],
                    ],
                    [
                        'name' => 'Custom',
                        'price' => 'Let\'s talk',
                        'price_suffix' => '',
                        'summary' => 'Enterprise sites, e-commerce stores, or multi-location brands. Let\'s build a plan that fits you.',
                        'badge' => '',
                        'cta_text' => 'Talk to Us',
                        'cta_url' => '#contact',
                        'features' => [
                            'Everything in Growth, scaled up',
                            'Unlimited keywords & page coverage',
                            'Dedicated senior SEO strategist',
                            'International & multi-language SEO',
                            'E-commerce SEO (product + category pages)',
                            'Custom reporting dashboard',
                            'Weekly strategy calls',
                            'Slack channel direct access',
                        ],
                    ],
                ],
            ]),
            self::section('faq', 'FAQ', 11, [
                'eyebrow' => 'Questions',
                'title' => 'Monthly SEO Services — Common<br>Questions',
                'items' => [
                    ['q' => 'How long until monthly SEO services show results?', 'a' => 'Most clients see their first measurable wins within about 90 days, with growth compounding month after month.'],
                    ['q' => 'Do I have to sign a long-term contract?', 'a' => 'No. All plans are month-to-month — we earn the renewal every month.'],
                    ['q' => 'What\'s actually included each month?', 'a' => 'Technical fixes, on-page optimization, keyword strategy, content, link building, and a plain-English report.'],
                    ['q' => 'What\'s the difference between the Essential and Growth plans?', 'a' => 'Growth adds more content, high-authority guest posts, broader keyword coverage, local SEO, weekly calls and priority support.'],
                    ['q' => 'Will you use AI to write my content?', 'a' => 'No. All content is human-written — no thin, AI-spun filler.'],
                    ['q' => 'Can you show me actual client results?', 'a' => 'Yes — see the live Search Console reports in the Results section above.'],
                ],
            ]),
            self::section('contact', 'Lead form', 12, [
                'eyebrow' => 'Start now',
                'title' => 'Get Your Free Monthly SEO Plan',
                'lede' => 'Tell us about your site and goals. We\'ll send back a straight-talking plan — the keywords worth chasing, what\'s holding you back, and exactly how our monthly SEO services would get you there.',
                'points' => [
                    ['icon_image' => '', 'icon' => 'search', 'text' => 'A free audit of your biggest ranking gaps'],
                    ['icon_image' => '', 'icon' => 'tag', 'text' => 'Upfront pricing — no obligation, no pressure'],
                    ['icon_image' => '', 'icon' => 'user', 'text' => 'A reply from a real SEO strategist, not a bot'],
                ],
                'form_title' => 'Request your plan',
                'form_sub' => 'Takes under a minute. We reply within one business day.',
                'page_type' => 'monthly_seo',
                'default_service' => 'Monthly SEO Services',
                'fields' => [
                    'name_label' => 'Full name',
                    'name_placeholder' => 'Full name',
                    'email_label' => 'Work email',
                    'email_placeholder' => 'Work email',
                    'website_label' => 'Website URL',
                    'website_placeholder' => 'Website URL',
                    'country_label' => 'Country',
                    'service_label' => 'Which plan interests you?',
                    'message_label' => 'Anything else we should know?',
                    'message_placeholder' => 'Anything else we should know?',
                    'name_icon_image' => '',
                    'email_icon_image' => '',
                    'website_icon_image' => '',
                    'country_icon_image' => '',
                    'service_icon_image' => '',
                    'message_icon_image' => '',
                ],
                'service_options' => ['Essential', 'Growth', 'Custom'],
                'submit_text' => 'Send Me My Free Plan',
            ]),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Section
     */
    private static function section(string $key, string $label, int $sort, array $data): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'sort_order' => $sort,
            'data' => $data,
        ];
    }
}
