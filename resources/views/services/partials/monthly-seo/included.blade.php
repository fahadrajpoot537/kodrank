@php $d = $s['included'] ?? []; @endphp
<section class="mk-sec mk-ink mk-include-sec">
  <div class="mk-wrap mk-include">
    <div>
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{{ $d['title'] ?? '' }}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
      @if(!empty($d['cta_text']))
        <a class="mk-btn" href="{{ $d['cta_url'] ?? '#pricing' }}">{{ $d['cta_text'] }} <span>→</span></a>
      @endif
    </div>
    <div class="mk-feature-grid">
      @foreach($d['cards'] ?? [] as $card)
        <article class="mk-feature">
          <div class="mk-feature-top">
            <span class="mk-ic">@include('services.partials.monthly-seo.icon', ['name' => \App\Support\MonthlySeoKodrankContent::icon($card['icon'] ?? '', ['gear', 'pen', 'target', 'link', 'doc', 'chart'][$loop->index % 6]), 'src' => $card['icon_image'] ?? ''])</span>
            <span class="mk-feature-check" aria-hidden="true">@if(\App\Support\MonthlySeoKodrankContent::url($d['check_image'] ?? '') !== '')<img src="{{ \App\Support\MonthlySeoKodrankContent::url($d['check_image']) }}" alt="">@else✓@endif</span>
          </div>
          <h3>{{ $card['title'] ?? '' }}</h3>
          <p>{{ $card['body'] ?? '' }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
