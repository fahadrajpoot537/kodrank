@php
  $problem = $c['problem'] ?? [];
  $illust = home_media_url($problem['illustration_image'] ?? '', 'media/home/kr-search-illust.png');
  $illustAlt = $problem['illustration_image_alt'] ?? 'Google search showing no results for your website';
  $fallbackIcons = ['bi-window', 'bi-file-earmark-text', 'bi-controller'];
@endphp
<section class="problem-section" id="problem">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        @if(!empty($problem['eyebrow']))
          <div class="section-label">{{ $problem['eyebrow'] }}</div>
        @endif
        <h2 class="section-title">
          @if(!empty($problem['title_html']))
            {!! $problem['title_html'] !!}
          @else
            {{ $problem['title'] ?? '' }}
          @endif
        </h2>
        @if(!empty($problem['lede']))
          <p class="section-description">{{ $problem['lede'] }}</p>
        @endif
      </div>
      <div class="col-lg-6">
        @if($illust !== '')
          <div class="search-illustration">
            <img src="{{ $illust }}" alt="{{ $illustAlt }}">
          </div>
        @endif
      </div>
    </div>

    <div class="row g-4 mt-4" id="pricing">
      @foreach($problem['cards'] ?? [] as $i => $card)
        @php $icon = home_media_url($card['icon_image'] ?? ''); @endphp
        <div class="col-lg-4 col-md-6">
          <div class="problem-card">
            <div class="problem-side">
              <div class="card-number">{{ $card['num'] ?? str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</div>
              <div class="card-icon">
                @if($icon !== '')
                  <img src="{{ $icon }}" alt="{{ $card['icon_image_alt'] ?? ($card['title'] ?? '') }}">
                @else
                  <i class="bi {{ $fallbackIcons[$i] ?? 'bi-window' }}"></i>
                @endif
              </div>
            </div>
            <div class="problem-body">
              <h5>{{ $card['title'] ?? '' }}</h5>
              <p>{!! $card['body'] ?? '' !!}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    @if(!empty($problem['statement']))
      <div class="bottom-info">
        <div class="bottom-info-icon">
          @php $statementIcon = home_media_url($problem['statement_icon_image'] ?? ''); @endphp
          @if($statementIcon !== '')
            <img src="{{ $statementIcon }}" alt="">
          @else
            <i class="bi bi-megaphone-fill"></i>
          @endif
        </div>
        <p>{!! $problem['statement'] !!}</p>
      </div>
    @endif
  </div>
</section>
