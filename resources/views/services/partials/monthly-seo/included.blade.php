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
          <span class="mk-ic">{{ $card['icon'] ?? '' }}</span>
          <h3>{{ $card['title'] ?? '' }}</h3>
          <p>{{ $card['body'] ?? '' }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
