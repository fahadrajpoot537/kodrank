@php
  $industries = $c['industries'] ?? [];
  $indIcons = [
    'Retail' => 'bi-cart3',
    'Food & Beverage' => 'bi-cup-hot',
    'Fashion & Apparel' => 'bi-handbag',
    'Manufacturing' => 'bi-building-gear',
    'Travel' => 'bi-luggage',
    'Education' => 'bi-mortarboard',
    'Entertainment & Media' => 'bi-play-btn',
    'Healthcare' => 'bi-heart-pulse',
    'eCommerce' => 'bi-bag',
    'Real Estate' => 'bi-house',
    'Finance & Banking' => 'bi-bank',
    'Technology' => 'bi-cpu',
    'Automotive' => 'bi-car-front',
    'Non-Profit' => 'bi-heart',
    'Legal Services' => 'bi-briefcase',
  ];
@endphp
<section class="kr-industries" id="industries">
  <div class="kr-wrap">
    <div class="kr-center-head">
      @if(!empty($industries['eyebrow']))
        <div class="kr-eyebrow center">{{ $industries['eyebrow'] }}</div>
      @endif
      <h2>{{ $industries['title'] ?? '' }}</h2>
      @if(!empty($industries['lede']))
        <p>{{ $industries['lede'] }}</p>
      @endif
    </div>
    <div class="kr-ind-grid">
      @foreach($industries['items'] ?? [] as $item)
        @php
          $name = $item['name'] ?? '';
          $iconImage = home_media_url($item['icon_image'] ?? '');
          $url = $item['url'] ?? '#contact';
          if ($url === '' || $url === '#') { $url = '#contact'; }
        @endphp
        <a class="kr-ind-card" href="{{ $url }}">
          <div class="kr-ind-inner">
            <span class="kr-ind-ico">
              @if($iconImage !== '')
                <img src="{{ $iconImage }}" alt="{{ $item['icon_image_alt'] ?? $name }}">
              @else
                <i class="bi {{ $item['icon'] ?? ($indIcons[$name] ?? 'bi-grid') }}"></i>
              @endif
            </span>
            <strong>{{ $name }}</strong>
            <span class="kr-ind-go"><i class="bi bi-arrow-right"></i></span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
