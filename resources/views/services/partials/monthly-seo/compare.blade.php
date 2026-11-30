@php $d = $s['compare'] ?? []; @endphp
<section class="mk-sec mk-compare">
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">@if(!empty($d['title_html'])){!! $d['title_html'] !!}@else{{ $d['title'] ?? '' }}@endif</h2>
    </div>
    <div class="mk-cmp-grid">
      <div class="mk-cmp">
        <h3>{{ $d['other_title'] ?? '' }}</h3>
        <ul>
          @foreach($d['other_items'] ?? [] as $item)
            <li>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
      </div>
      <div class="mk-cmp is-us">
        @if(!empty($d['badge']))<span class="mk-badge">{{ $d['badge'] }}</span>@endif
        <h3>{{ $d['us_title'] ?? '' }}</h3>
        <ul>
          @foreach($d['us_items'] ?? [] as $item)
            <li>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</section>
