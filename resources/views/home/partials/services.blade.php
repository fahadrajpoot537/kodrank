@php
  $services = $c['services'] ?? [];
  $groupIcons = ['bi-code-slash', 'bi-search', 'bi-stars'];
  $itemIcons = ['bi-window', 'bi-bag', 'bi-arrow-repeat', 'bi-bar-chart', 'bi-heart-pulse', 'bi-link-45deg', 'bi-chat-square-quote', 'bi-globe2'];
  $defaultImages = [
    'Custom Website Development' => 'media/home/kr-svc-web.png',
    'SaaS SEO Services' => 'media/home/kr-svc-seo.png',
    'AEO Services' => 'media/home/kr-svc-aeo.png',
  ];
  $artIcons = [
    'Custom Website Development' => 'bi-laptop',
    'E-Commerce Development' => 'bi-bag-check',
    'Website Redesign & Migration' => 'bi-phone',
    'Technical SEO' => 'bi-gear',
    'On-Page SEO' => 'bi-file-earmark-text',
    'Monthly SEO Services' => 'bi-calendar3',
    'SaaS SEO Services' => 'bi-graph-up-arrow',
    'Healthcare SEO Services' => 'bi-activity',
    'Guest Posting Services' => 'bi-link',
  ];
@endphp
<section class="kr-services" id="services">
  <div class="kr-wrap">
    <div class="kr-head-split">
      <div>
        @if(!empty($services['eyebrow']))
          <div class="kr-eyebrow">{{ $services['eyebrow'] }}</div>
        @endif
        <h2>{{ $services['title'] ?? '' }}</h2>
      </div>
      @if(!empty($services['lede']))
        <p class="kr-lede">{{ $services['lede'] }}</p>
      @endif
    </div>

    @foreach($services['groups'] ?? [] as $gi => $group)
      @php
        $items = $group['items'] ?? [];
        $isTwo = (($group['layout'] ?? '') === 'aeo-geo') || count($items) === 2;
        $ctaText = $group['cta_text'] ?? ($gi === 0 ? ($services['web_cta_text'] ?? '') : ($gi === 1 ? ($services['seo_cta_text'] ?? '') : ($services['ai_cta_text'] ?? '')));
        $ctaUrl = $group['cta_url'] ?? ($gi === 0 ? ($services['web_cta_url'] ?? '/services') : ($gi === 1 ? ($services['seo_cta_url'] ?? '/digital-marketing-services') : ($services['ai_cta_url'] ?? '/aeo-services')));
      @endphp
      <div class="kr-svc-rowhead">
        <div class="kr-svc-badge"><span><i class="bi {{ $group['icon'] ?? $groupIcons[$gi % count($groupIcons)] }}"></i></span> {{ $group['title'] ?? '' }}</div>
        @if(!empty($group['subtitle']))
          <div class="kr-svc-tag">{{ $group['subtitle'] }}</div>
        @endif
      </div>
      <div class="kr-svc-grid{{ $isTwo ? ' two' : '' }}">
        @foreach($items as $ii => $item)
          @php
            $title = $item['title'] ?? '';
            $photo = home_media_url($item['image'] ?? '', $defaultImages[$title] ?? '');
            $artIcon = trim((string) ($item['art_icon'] ?? ($artIcons[$title] ?? '')));
            $url = \App\Support\CmsPageDefaults::resolveHomepageServiceUrl($title, $item['link_url'] ?? '');
          @endphp
          <article class="kr-svc-card">
            @if($photo !== '')
              <div class="kr-svc-photo"><img src="{{ $photo }}" alt="{{ $item['image_alt'] ?? $title }}"></div>
            @else
              <div class="kr-svc-photo kr-svc-photo-ico"><i class="bi {{ $item['icon'] ?? $itemIcons[($gi * 3 + $ii) % count($itemIcons)] }}"></i></div>
            @endif
            <div class="kr-svc-top">
              <div class="kr-svc-ico"><i class="bi {{ $item['icon'] ?? $itemIcons[($gi * 3 + $ii) % count($itemIcons)] }}"></i></div>
              <h3>{{ $title }}</h3>
              @if($isTwo)
                <span class="kr-svc-check"><i class="bi bi-check-lg"></i></span>
              @endif
            </div>
            <p>{{ $item['body'] ?? '' }}</p>
            <a href="{{ $url }}">{{ $item['link_text'] ?? 'Learn more' }} <i class="bi bi-arrow-right"></i></a>
            @if($artIcon !== '' && ! $isTwo)
              <i class="bi {{ $artIcon }} kr-svc-art"></i>
            @endif
          </article>
        @endforeach
      </div>
      <div class="kr-svc-mobile">
        <button type="button" class="kr-svc-next" aria-label="Next {{ $group['title'] ?? 'service' }}"><i class="bi bi-chevron-right"></i></button>
        <div class="kr-svc-pager">
          @foreach($items as $ii => $item)
            <i @if($ii === 0) class="on" @endif></i>
          @endforeach
        </div>
        @if($ctaText !== '')
          <a href="{{ $ctaUrl }}">{{ $ctaText }} <i class="bi bi-arrow-right"></i></a>
        @endif
      </div>
    @endforeach

    @if(!empty($services['seo_cta_text']))
      <div class="kr-svc-more">
        <a href="{{ $services['seo_cta_url'] ?? '/digital-marketing-services' }}">{{ $services['seo_cta_text'] }} <i class="bi bi-arrow-right"></i></a>
      </div>
    @endif
  </div>
</section>
