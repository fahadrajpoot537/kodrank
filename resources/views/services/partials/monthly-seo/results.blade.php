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
      @if(!empty($d['eyebrow']))<div class="mk-kicker">— {{ $d['eyebrow'] }} —</div>@endif
      <h2 class="mk-h">{!! $d['title'] ?? '' !!}</h2>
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
