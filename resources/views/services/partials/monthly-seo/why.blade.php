@php $d = $s['why'] ?? []; @endphp
<section class="mk-sec mk-why">
  <div class="mk-wrap mk-split">
    <div>
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{{ $d['title'] ?? '' }}</h2>
      @if(!empty($d['body']))
        @php
          $mkBody = e($d['body']);
          $mkMark = e('you pay once, then watch the results drain away.');
          if (str_contains($mkBody, $mkMark)) {
              $mkBody = str_replace($mkMark, '<b class="mk-hit">'.$mkMark.'</b>', $mkBody);
          }
        @endphp
        <p class="mk-copy">{!! $mkBody !!}</p>
      @endif
      @if(!empty($d['body_2']))<p class="mk-copy">{{ $d['body_2'] }}</p>@endif
    </div>
    <div class="mk-card">
      <div class="mk-card-top">
        <span>— {{ $d['card_label'] ?? '' }}</span>
        @if(!empty($d['card_badge']))<span class="mk-tag">{{ $d['card_badge'] }}</span>@endif
      </div>
      <h3>{{ $d['card_title'] ?? '' }}</h3>
      @foreach($d['items'] ?? [] as $item)
        <div class="mk-row">
          <div>
            <b>{{ $item['title'] ?? '' }}</b>
            <small>{{ $item['detail'] ?? '' }}</small>
          </div>
          @if(!empty($item['tag']))<span class="mk-tag">{{ $item['tag'] }}</span>@endif
        </div>
      @endforeach
      <div class="mk-card-foot">
        <span><b>↻ {{ $d['footer'] ?? '' }}</b> — {{ $d['footer_note'] ?? '' }}</span>
        <em>{{ $d['footer_aside'] ?? '' }}</em>
      </div>
    </div>
  </div>
</section>
