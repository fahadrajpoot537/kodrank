<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="google-site-verification" content="La0Efnwf3komQ9_YBkgrh6FM0y_BiiBlKWhkjiO1b-k" />
@php
  $site = $c['site'] ?? [];
  $pageTitle = $pageTitle ?? null;
  $seoTitle = $pageTitle ?? ($site['seo_title'] ?? ($site['meta_title'] ?? ($site['brand_name'] ?? 'KodRank')));
  $seoDescription = $pageDescription ?? ($site['seo_description'] ?? ($site['meta_description'] ?? ''));
  $ogTitle = $site['og_title'] ?? $seoTitle;
  $ogDescription = $site['og_description'] ?? $seoDescription;
  $ogImagePath = !empty($pageOgImage) ? $pageOgImage : ($site['og_image'] ?? 'media/home/kr-hero-bg.png');
  $ogImage = str_starts_with($ogImagePath, 'http') ? $ogImagePath : asset(ltrim($ogImagePath, '/'));
  $canonical = !empty($site['canonical_url']) && empty($pageTitle) ? $site['canonical_url'] : url()->current();
  $robots = $site['robots'] ?? 'index, follow';
  $keywords = $site['keywords'] ?? 'web development, SEO services, technical SEO, custom websites, KodRank';
  $brand = $site['brand_name'] ?? 'KodRank';
  $ogType = $site['og_type'] ?? 'website';
  $twitterCard = $site['twitter_card'] ?? 'summary_large_image';
  $twitterSite = $site['twitter_site'] ?? '';
  $locale = str_replace('_', '-', app()->getLocale());
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
@if($keywords !== '')
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="robots" content="{{ $robots }}">
<meta name="author" content="{{ $brand }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $site['og_image_alt'] ?? ($site['hero_image_alt'] ?? $brand.' — web development and SEO services') }}">
<meta property="og:locale" content="{{ $locale }}">
<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<meta name="twitter:image:alt" content="{{ $site['og_image_alt'] ?? ($site['hero_image_alt'] ?? $brand.' — web development and SEO services') }}">
@if($twitterSite !== '')
<meta name="twitter:site" content="{{ $twitterSite }}">
@endif
<meta name="theme-color" content="#0C0C10">
<meta name="format-detection" content="telephone=yes">
@include('partials.favicon')
@include('partials.schema-jsonld-home')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ \App\Support\PublicCss::href('css/home.css') }}">
<link rel="stylesheet" href="{{ \App\Support\PublicCss::href('css/home-extra.css') }}">
<link rel="stylesheet" href="{{ \App\Support\PublicCss::href('css/page-industries.css') }}">
<link rel="stylesheet" href="{{ \App\Support\PublicCss::href('css/home-new.css') }}">
@include('partials.clarity')
@stack('head')
</head>
<body class="page-home-new">
@yield('content')
<script src="{{ asset('js/home.js') }}?v={{ @filemtime(public_path('js/home.js')) ?: time() }}" defer></script>
<script src="{{ asset('js/home-new.js') }}?v={{ @filemtime(public_path('js/home-new.js')) ?: time() }}" defer></script>
@include('partials.recaptcha-script')
@include('partials.wapp')
@stack('scripts')
</body>
</html>
