@php
  $get = $c['get'] ?? [];
  $pkgIcons = ['bi-code-slash', 'bi-search', 'bi-file-earmark-text', 'bi-graph-up-arrow'];
  $pkgArt = [
    'media/home/kr-pkg-laptop.png',
    'media/home/kr-pkg-seo.png',
    'media/home/kr-pkg-content.png',
    'media/home/kr-pkg-target.png',
  ];
@endphp
<section class="package-section" id="package">
  <div class="container">
    <div class="package-heading">
      <div class="package-heading-left">
        @if(!empty($get['eyebrow']))
          <div class="package-label">{{ $get['eyebrow'] }}</div>
        @endif
        <h2>
          @if(!empty($get['title_html']))
            {!! $get['title_html'] !!}
          @else
            {{ $get['title'] ?? '' }}
          @endif
        </h2>
      </div>
      <div class="package-heading-right">
        @if(!empty($get['lede']))
          <p>{{ $get['lede'] }}</p>
        @endif
      </div>
    </div>

    <div class="row g-4">
      @foreach($get['cards'] ?? [] as $i => $card)
        @php
          $iconImage = home_media_url($card['icon_image'] ?? '');
          $artImage = home_media_url($card['art_image'] ?? '', $pkgArt[$i] ?? '');
        @endphp
        <div class="col-lg-6">
          <div class="package-card">
            <div class="package-card-top">
              <div class="package-icon">
                @if($iconImage !== '')
                  <img src="{{ $iconImage }}" alt="{{ $card['icon_image_alt'] ?? '' }}">
                @else
                  <i class="bi {{ $card['icon'] ?? $pkgIcons[$i % count($pkgIcons)] }}"></i>
                @endif
              </div>
              <div>
                <h4>{{ $card['title'] ?? '' }}</h4>
                <p class="package-card-description">{{ $card['body'] ?? '' }}</p>
              </div>
            </div>
            <ul class="package-features">
              @foreach($card['checks'] ?? [] as $check)
                <li><i class="bi bi-check-circle"></i> {{ $check }}</li>
              @endforeach
            </ul>
            @if($artImage !== '')
              <div class="package-art">
                <img src="{{ $artImage }}" alt="{{ $card['art_image_alt'] ?? ($card['title'] ?? '') }}">
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
