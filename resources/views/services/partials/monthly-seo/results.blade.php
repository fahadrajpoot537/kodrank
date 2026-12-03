@php
  $d = $s['results'] ?? [];
  $mkSrc = function ($path) {
      $path = trim((string) $path);
      if ($path === '') return '';
      if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) return $path;
      return asset(ltrim($path, '/'));
  };
@endphp
<section class="mk-sec mk-ink mk-results" id="results">
  <div class="mk-wrap">
    <div class="mk-center">
      <div class="mk-kicker">{{ $d['kicker'] ?? 'Client Results' }}</div>
      <h2 class="mk-h">{!! preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', (string) ($d['title'] ?? '')) !!}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
    </div>
    <div class="mk-cases">
      @foreach($d['cases'] ?? [] as $case)
        @php $shot = $mkSrc($case['image'] ?? ''); @endphp
        <article class="mk-case">
          <div class="mk-shot">
            @if($shot !== '')
              <img src="{{ $shot }}" alt="{{ $case['image_alt'] ?? '' }}">
            @else
              {{ $case['shot_label'] ?? '' }}
            @endif
          </div>
          <div class="mk-case-b">
            @if(!empty($case['badge']))<span class="mk-pill">{{ $case['badge'] }}</span>@endif
            <h3>{{ $case['title'] ?? '' }}</h3>
            <div class="mk-spark" aria-hidden="true">
              <b>{{ $case['spark_label'] ?? 'Organic Clicks' }}</b>
              @if(\App\Support\MonthlySeoKodrankContent::url($case['spark_image'] ?? '') !== '')
                <img src="{{ \App\Support\MonthlySeoKodrankContent::url($case['spark_image']) }}" alt="">
              @else
              <svg viewBox="0 0 200 60" preserveAspectRatio="none"><polyline fill="none" stroke="currentColor" stroke-width="2" points="{{ $loop->even ? '0,52 20,48 40,50 60,38 80,40 100,28 120,30 140,18 160,22 180,10 200,8' : '0,50 20,46 40,40 60,44 80,30 100,34 120,20 140,24 160,12 180,16 200,6' }}"/></svg>
              @endif
            </div>
            @if(!empty($case['body']))<p>{{ $case['body'] }}</p>@endif
            <div class="mk-metrics">
              @foreach($case['metrics'] ?? [] as $metric)
                <div>
                  <strong>{{ $metric['value'] ?? '' }}</strong>
                  <small>{{ $metric['label'] ?? '' }}</small>
                </div>
              @endforeach
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
