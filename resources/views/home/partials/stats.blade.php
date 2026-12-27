@php
  $statIcons = ['bi-people-fill', 'bi-star-fill', 'bi-bullseye', 'bi-bar-chart-line'];
@endphp
<section class="kr-stats-band">
  <div class="kr-wrap">
    <div class="kr-stats">
      @foreach($c['stats']['items'] ?? [] as $i => $stat)
        @php
          $iconImage = home_media_url($stat['icon_image'] ?? '');
          $value = (string) ($stat['value'] ?? '');
          $suffix = (string) ($stat['suffix'] ?? '');
        @endphp
        <div class="kr-stat">
          <span>
            @if($iconImage !== '')
              <img src="{{ $iconImage }}" alt="{{ $stat['icon_image_alt'] ?? '' }}">
            @else
              <i class="bi {{ $stat['icon'] ?? $statIcons[$i % count($statIcons)] }}"></i>
            @endif
          </span>
          <div>
            <b>{{ $value }}{{ $suffix }}</b>
            <small>{{ $stat['label'] ?? '' }}</small>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
