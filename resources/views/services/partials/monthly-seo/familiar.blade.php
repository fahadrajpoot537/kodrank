@php $d = $s['familiar'] ?? []; @endphp
<section class="mk-sec mk-warm mk-familiar">
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{!! preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', (string) ($d['title'] ?? '')) !!}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
    </div>
    <div class="mk-cards-4">
      @foreach($d['cards'] ?? [] as $card)
        <article class="mk-pain">
          <div class="mk-pain-top">
            <span class="mk-ic">@include('services.partials.monthly-seo.icon', ['name' => \App\Support\MonthlySeoKodrankContent::icon($card['icon'] ?? '', ['trend-down', 'doc', 'flat', 'alert'][$loop->index % 4]), 'src' => $card['icon_image'] ?? ''])</span>
            <span class="mk-num">{{ $card['num'] ?? '' }}</span>
          </div>
          <h3>{{ $card['title'] ?? '' }}</h3>
          <p>{{ $card['body'] ?? '' }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
