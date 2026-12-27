@php
  $hero = $c['hero'] ?? [];
  $heroBg = home_media_url($hero['background_image'] ?? '', 'media/home/kr-hero-bg.png');
  $heroAlt = $hero['background_image_alt'] ?? ($c['site']['hero_image_alt'] ?? 'KodRank web development and SEO services');
  $heroVideoRaw = trim((string) ($hero['video_url'] ?? ''));
  $heroVideo = $heroVideoRaw !== '' ? home_media_url($heroVideoRaw) : '';
  $heroVideoIsFile = $heroVideo !== '' && ! preg_match('~(youtube\.com|youtu\.be|vimeo\.com)~i', $heroVideo);
  $heroPoster = home_media_url($hero['video_poster'] ?? '', $heroBg);
  $heroVideoAlt = trim((string) ($hero['video_alt'] ?? '')) ?: $heroAlt;
  $heroVideoType = 'video/mp4';
  if (preg_match('~\.webm(\?.*)?$~i', $heroVideoRaw)) {
      $heroVideoType = 'video/webm';
  } elseif (preg_match('~\.(ogg|ogv)(\?.*)?$~i', $heroVideoRaw)) {
      $heroVideoType = 'video/ogg';
  }
  $heroBgImage = $heroVideoIsFile ? $heroPoster : $heroBg;
  $heroBgStyle = '';
  if ($heroBgImage !== '') {
      $heroBgStyle = $heroVideoIsFile
          ? "background-image: url('{$heroBgImage}')"
          : "background-image: linear-gradient(90deg, rgba(12,12,16,.97) 0%, rgba(12,12,16,.90) 36%, rgba(12,12,16,.48) 62%, rgba(12,12,16,.16) 100%), url('{$heroBgImage}')";
  }
@endphp
<section class="hero-section{{ $heroVideoIsFile ? ' has-hero-video' : '' }}" id="home" @if($heroBgStyle !== '') style="{{ $heroBgStyle }}" @endif aria-label="{{ $heroVideoIsFile ? $heroVideoAlt : $heroAlt }}">
  @if($heroVideoIsFile)
    <video class="hero-video" autoplay muted loop playsinline preload="metadata" @if($heroPoster !== '') poster="{{ $heroPoster }}" @endif aria-hidden="true">
      <source src="{{ $heroVideo }}" type="{{ $heroVideoType }}">
    </video>
    <div class="hero-overlay" aria-hidden="true"></div>
  @endif
  <div class="container">
    <div class="hero-content">
      <h1>
        @if(!empty($hero['title_html']))
          {!! $hero['title_html'] !!}
        @else
          {{ $hero['title'] ?? '' }}
          @if(!empty($hero['title_em']))
            <span>{{ $hero['title_em'] }}</span>
          @endif
        @endif
      </h1>
      @if(!empty($hero['sub']))
        <p class="hero-subtitle">{{ $hero['sub'] }}</p>
      @endif
      @if(!empty($hero['supporting']))
        <p class="hero-description">{{ $hero['supporting'] }}</p>
      @endif
      <div class="hero-buttons">
        @if(!empty($hero['primary_cta_text']))
          <a href="{{ $hero['primary_cta_url'] ?? '#contact' }}" class="quote-btn">
            {{ $hero['primary_cta_text'] }} <i class="bi bi-arrow-right"></i>
          </a>
        @endif
        @if(!empty($hero['secondary_cta_text']))
          <a href="{{ $hero['secondary_cta_url'] ?? '#how-we-work' }}" class="secondary-btn">
            {{ $hero['secondary_cta_text'] }}
          </a>
        @endif
      </div>
    </div>
  </div>
</section>
