@php $d = $s['faq'] ?? []; @endphp
<section class="mk-sec mk-faq" id="faq">
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{!! preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', (string) ($d['title'] ?? '')) !!}</h2>
    </div>
    <div class="mk-acc">
      @foreach($d['items'] ?? [] as $item)
        <details>
          <summary>{{ $item['q'] ?? '' }}</summary>
          <p>{{ $item['a'] ?? '' }}</p>
        </details>
      @endforeach
    </div>
  </div>
</section>
