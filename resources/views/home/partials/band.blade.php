@php
  $band = $c['band'] ?? [];
  $bandBg = home_media_url($band['background_image'] ?? '');
  $bandIcons = ['bi-search', 'bi-bar-chart', 'bi-code-slash', 'bi-chat-dots'];
@endphp
<section class="kr-audit" id="audit" @if($bandBg !== '') style="background-image:url('{{ $bandBg }}')" @endif>
  <div class="kr-wrap kr-audit-grid">
    <div>
      @if(!empty($band['eyebrow']))
        <div class="kr-eyebrow">{{ $band['eyebrow'] }}</div>
      @endif
      <h2>
        @if(!empty($band['title_html']))
          {!! $band['title_html'] !!}
        @else
          {{ $band['title'] ?? '' }}
        @endif
      </h2>
      @if(!empty($band['body']))
        <p>{{ $band['body'] }}</p>
      @endif
      <div class="kr-audit-actions">
        @if(!empty($band['cta_text']))
          <a class="kr-btn-orange" href="{{ $band['cta_url'] ?? '#contact' }}"><i class="bi bi-rocket-takeoff"></i> {{ $band['cta_text'] }}</a>
        @endif
        @if(!empty($band['secondary_cta_text']))
          <a class="kr-btn-ghost" href="{{ $band['secondary_cta_url'] ?? '#contact' }}"><i class="bi bi-calendar3"></i> <span>{{ $band['secondary_cta_text'] }}</span></a>
        @endif
      </div>
    </div>
    <div class="kr-audit-list">
      @foreach($band['items'] ?? [] as $i => $item)
        @php $iconImage = home_media_url($item['icon_image'] ?? ''); @endphp
        <div>
          <span>
            @if($iconImage !== '')
              <img src="{{ $iconImage }}" alt="">
            @else
              <i class="bi {{ $item['icon'] ?? $bandIcons[$i % count($bandIcons)] }}"></i>
            @endif
          </span>
          <i class="bi bi-chevron-right" style="color:#F3791F"></i>
          {{ $item['text'] ?? '' }}
        </div>
      @endforeach
    </div>
  </div>
</section>
