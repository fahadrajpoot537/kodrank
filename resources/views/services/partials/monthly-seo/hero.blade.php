@php
  $d = $s['hero'] ?? [];
  $kpis = $d['kpis'] ?? [];
  $bars = $d['bars'] ?? [];
@endphp
<section class="mk-hero">
  <div class="mk-wrap">
    <div class="mk-hero-grid">
      <div>
        @include('services.partials.shared.breadcrumb', ['crumbs' => [
          ['label' => 'Home', 'url' => route('home')],
          ['label' => 'Services', 'url' => route('services.index')],
          ['label' => $page->name ?? 'Monthly SEO Services', 'url' => ''],
        ]])
        <span class="mk-eyebrow"><i></i> {{ $d['eyebrow'] ?? '' }} @if(!empty($d['eyebrow_accent']))<b>| {{ $d['eyebrow_accent'] }}</b>@endif</span>
        @php
          $mkTitle = (string) ($d['title_html'] ?? '');
          if ($mkTitle === '') $mkTitle = e($d['title'] ?? '');
          else $mkTitle = preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', $mkTitle);
        @endphp
        <h1>{!! $mkTitle !!}</h1>
        @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
        <div class="mk-actions">
          @if(!empty($d['cta_text']))
            <a class="mk-btn" href="{{ $d['cta_url'] ?? '#contact' }}">{{ $d['cta_text'] }} <span>→</span></a>
          @endif
          @if(!empty($d['note']))<span class="mk-note">{{ $d['note'] }}</span>@endif
        </div>
      </div>
      <div>
        @if(!empty($d['score_label']) || !empty($d['score_value']))
          <div class="mk-score">● {{ $d['score_label'] ?? '' }} <b>{{ $d['score_value'] ?? '' }}</b></div>
        @endif
        @if(\App\Support\MonthlySeoKodrankContent::url($d['visual_image'] ?? '') !== '')
          <img class="mk-hero-visual" src="{{ \App\Support\MonthlySeoKodrankContent::url($d['visual_image']) }}" alt="{{ $d['dash_title'] ?? 'SEO and revenue dashboard' }}">
        @else
        <div class="mk-dash">
          <div class="mk-dash-h">
            <span><span class="mk-dots"><i style="background:#FB7185"></i><i style="background:#FBBF24"></i><i style="background:#34D399"></i></span>{{ $d['dash_title'] ?? '' }}</span>
            @if(!empty($d['live_label']))<span class="mk-live">{{ $d['live_label'] }}</span>@endif
          </div>
          <div class="mk-dash-b">
            <div class="mk-kpis">
              @foreach($kpis as $kpi)
                <div class="mk-kpi {{ !empty($kpi['highlight']) ? 'is-hot' : '' }}">
                  <small>{{ $kpi['label'] ?? '' }}</small>
                  <strong>{{ $kpi['value'] ?? '' }}</strong>
                  <em>{{ $kpi['note'] ?? '' }}</em>
                </div>
              @endforeach
            </div>
            <div class="mk-chart">
              @foreach($bars as $i => $bar)
                @php $h = max(8, min(100, (int) ($bar['height'] ?? 40))); @endphp
                <i style="height:{{ $h }}%;opacity:{{ number_format(0.45 + ($i * 0.1), 2) }}"></i>
              @endforeach
            </div>
          </div>
        </div>
        @endif
        @if(!empty($d['growth_label']) || !empty($d['growth_value']))
          <div class="mk-growth"><span class="mk-score">● {{ $d['growth_label'] ?? '' }} <b>{{ $d['growth_value'] ?? '' }}</b></span></div>
        @endif
      </div>
    </div>
  </div>
</section>
