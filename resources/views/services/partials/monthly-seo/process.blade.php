@php $d = $s['process'] ?? []; @endphp
<section class="mk-sec mk-process">
  <div class="mk-wrap">
    <div class="mk-center">
      <h2 class="mk-h">{{ $d['title'] ?? '' }}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
    </div>
    <div class="mk-cards-4">
      @foreach($d['steps'] ?? [] as $step)
        <article class="mk-step">
          <div class="mk-step-top">
            <span class="mk-num">{{ $step['num'] ?? '' }}</span>
            <span class="mk-ic">@include('services.partials.monthly-seo.icon', ['name' => \App\Support\MonthlySeoKodrankContent::icon($step['icon'] ?? '', ['search', 'check', 'chart', 'refresh'][$loop->index % 4]), 'src' => $step['icon_image'] ?? ''])</span>
          </div>
          <h3>{{ $step['title'] ?? '' }}</h3>
          <p>{{ $step['body'] ?? '' }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
