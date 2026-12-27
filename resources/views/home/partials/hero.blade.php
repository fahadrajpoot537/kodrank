@php
  $hero = $c['hero'] ?? [];
  $heroBg = home_media_url($hero['background_image'] ?? '', 'media/home/kr-hero-bg.png');
  $heroAlt = $hero['background_image_alt'] ?? ($c['site']['hero_image_alt'] ?? 'KodRank web development and SEO services');
@endphp
<section class="hero-section" id="home" @if($heroBg !== '') style="background-image: linear-gradient(90deg, rgba(12,12,16,.97) 0%, rgba(12,12,16,.90) 36%, rgba(12,12,16,.48) 62%, rgba(12,12,16,.16) 100%), url('{{ $heroBg }}')" @endif aria-label="{{ $heroAlt }}">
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
