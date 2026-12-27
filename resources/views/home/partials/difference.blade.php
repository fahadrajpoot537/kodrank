@php $diff = $c['difference'] ?? []; @endphp
<section class="kr-diff" id="difference">
  <div class="kr-wrap">
    <div class="kr-head-split">
      <div>
        @if(!empty($diff['eyebrow']))
          <div class="kr-eyebrow">{{ $diff['eyebrow'] }}</div>
        @endif
        <h2>
          @if(!empty($diff['title_html']))
            {!! $diff['title_html'] !!}
          @else
            {{ $diff['title'] ?? '' }}
          @endif
        </h2>
      </div>
      @if(!empty($diff['lede']))
        <p class="kr-lede">{{ $diff['lede'] }}</p>
      @endif
    </div>

    <div class="kr-chart-card">
      <div>
        <div class="kr-chart-label"><i class="bi bi-bar-chart-fill" style="color:#F3791F"></i> {{ $diff['chart_label'] ?? 'Organic visibility from launch day' }}</div>
        <div class="kr-chart-plot">
          @php $chartImage = home_media_url($diff['chart_image'] ?? ''); @endphp
          @if($chartImage !== '')
            <img class="kr-chart-svg" src="{{ $chartImage }}" alt="{{ $diff['chart_image_alt'] ?? ($diff['chart_label'] ?? 'Organic visibility chart') }}">
          @else
            <svg class="kr-chart-svg" viewBox="0 0 420 210" fill="none" aria-hidden="true">
              <path d="M28 28h360M28 70h360M28 112h360M28 154h360" stroke="rgba(255,255,255,.12)"/>
              <path d="M40 148 C 110 142, 170 128, 230 116 C 290 104, 340 96, 388 88" stroke="#7A8B99" stroke-width="2" stroke-dasharray="6 6"/>
              <path d="M40 146 C 120 128, 170 70, 250 42 C 300 26, 350 22, 388 18" stroke="#F3791F" stroke-width="3"/>
              <path d="M40 146 C 120 128, 170 70, 250 42 C 300 26, 350 22, 388 18 L 388 154 L 40 154 Z" fill="rgba(243,121,31,.18)"/>
              <circle cx="40" cy="146" r="4.5" fill="#F3791F"/>
              <circle cx="388" cy="18" r="4.5" fill="#F3791F"/>
              <circle cx="388" cy="88" r="4.5" fill="#7A8B99"/>
              <rect x="52" y="78" width="118" height="34" rx="6" fill="#0C0C10" stroke="rgba(243,121,31,.55)"/>
              <text x="60" y="92" fill="#F3791F" font-size="8" font-weight="700">{{ $diff['chart_day_label'] ?? 'DAY 1' }}</text>
              <text x="60" y="104" fill="#E2E8F0" font-size="8">{{ $diff['chart_day_text'] ?? 'Indexed, structured, ranking' }}</text>
              <rect x="168" y="118" width="132" height="34" rx="6" fill="#0C0C10" stroke="rgba(255,255,255,.18)"/>
              <text x="176" y="132" fill="#94A3B8" font-size="8" font-weight="700">{{ $diff['chart_later_label'] ?? 'MONTHS 1–5' }}</text>
              <text x="176" y="144" fill="#CBD5E1" font-size="8">{{ $diff['chart_later_text'] ?? 'Second agency undoing the build' }}</text>
              <text x="28" y="188" fill="#94A3B8" font-size="11">Launch</text>
              <text x="148" y="188" fill="#94A3B8" font-size="11">+2 mo</text>
              <text x="248" y="188" fill="#94A3B8" font-size="11">+4 mo</text>
              <text x="348" y="188" fill="#94A3B8" font-size="11">+6 mo</text>
            </svg>
          @endif
          <div class="kr-chart-legend">
            <div><span class="solid"></span> {{ $diff['legend_solid'] ?? 'Built with SEO in the same sprint' }}</div>
            <div><span class="dash"></span> {{ $diff['legend_dash'] ?? 'SEO retrofitted after launch' }}</div>
          </div>
        </div>
      </div>
      <div class="kr-chart-copy">
        <h3>{{ $diff['side_title'] ?? '' }}</h3>
        <p>{{ $diff['side_body'] ?? '' }}</p>
      </div>
    </div>

    <div class="kr-compare">
      <article class="kr-compare-card light">
        <div class="kr-compare-hd">
          <span><i class="bi bi-x-lg"></i></span>
          <h3>{{ $diff['usual_title'] ?? '' }}</h3>
        </div>
        <ul>
          @foreach($diff['usual_items'] ?? [] as $item)
            <li><i class="bi bi-x"></i> {{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
      </article>
      <article class="kr-compare-card dark">
        <div class="kr-compare-hd">
          <span><i class="bi bi-layers"></i></span>
          <h3>{{ $diff['kodrank_title'] ?? '' }}</h3>
        </div>
        <ul>
          @foreach($diff['kodrank_items'] ?? [] as $item)
            <li><i class="bi bi-check-lg"></i> {{ is_array($item) ? ($item['text'] ?? '') : $item }}</li>
          @endforeach
        </ul>
      </article>
    </div>
  </div>
</section>
