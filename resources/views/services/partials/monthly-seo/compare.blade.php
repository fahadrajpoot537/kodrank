@php $d = $s['compare'] ?? []; @endphp
<section class="mk-sec mk-compare">
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      @php
        $mkTitle = (string) ($d['title_html'] ?? '');
        if ($mkTitle === '') $mkTitle = e($d['title'] ?? '');
        else $mkTitle = preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', $mkTitle);
      @endphp
      <h2 class="mk-h">{!! $mkTitle !!}</h2>
    </div>
    <div class="mk-cmp-grid">
      <div class="mk-cmp">
        <h3>{{ $d['other_title'] ?? '' }}</h3>
        <ul>
          @foreach($d['other_items'] ?? [] as $item)
            <li>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
        <div class="mk-art mk-art-doc" aria-hidden="true">
          @if(!empty($d['other_image']))
            <img class="mk-art-img" src="{{ asset(ltrim($d['other_image'], '/')) }}" alt="">
          @else
          <span class="mk-sheet mk-sheet-a"></span>
          <span class="mk-sheet mk-sheet-b"></span>
          <span class="mk-sheet mk-sheet-c"><b>SEO REPORT</b><i></i><i></i><i></i></span>
          <span class="mk-art-x">✕</span>
          @endif
        </div>
      </div>
      <div class="mk-cmp is-us">
        @if(!empty($d['badge']))<span class="mk-badge">{{ $d['badge'] }}</span>@endif
        <h3>{{ $d['us_title'] ?? '' }}</h3>
        <ul>
          @foreach($d['us_items'] ?? [] as $item)
            <li>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
        <div class="mk-art mk-art-lap" aria-hidden="true">
          @if(!empty($d['us_image']))
            <img class="mk-art-img" src="{{ asset(ltrim($d['us_image'], '/')) }}" alt="">
          @else
          <span class="mk-art-ok">✓</span>
          <span class="mk-screen"><i></i><i></i><i></i><i></i><i></i><svg viewBox="0 0 120 70" aria-hidden="true"><path d="M8 58 C 28 56, 36 40, 52 34 S 78 18, 112 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg></span>
          <span class="mk-base"></span>
          <span class="mk-glass"><b>SEO</b></span>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
