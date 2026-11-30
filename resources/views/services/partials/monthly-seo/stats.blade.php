@php $d = $s['stats'] ?? []; @endphp
<div class="mk-stats">
  <div class="mk-wrap">
    <div class="mk-stats-box">
      @foreach($d['items'] ?? [] as $item)
        <div class="mk-stat">
          <span class="mk-ic">{{ $item['icon'] ?? '' }}</span>
          <div>
            <strong>{{ $item['value'] ?? '' }}</strong>
            <small>{{ $item['label'] ?? '' }}</small>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
