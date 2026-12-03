@php $d = $s['stats'] ?? []; @endphp
<div class="mk-stats">
  <div class="mk-wrap">
    <div class="mk-stats-box">
      @foreach($d['items'] ?? [] as $item)
        <div class="mk-stat">
          <span class="mk-ic">@include('services.partials.monthly-seo.icon', ['name' => \App\Support\MonthlySeoKodrankContent::icon($item['icon'] ?? '', ['trend-up', 'key', 'eye', 'clock'][$loop->index % 4]), 'src' => $item['icon_image'] ?? '']) </span>
          <div>
            <strong>{{ $item['value'] ?? '' }}</strong>
            <small>{{ $item['label'] ?? '' }}</small>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
