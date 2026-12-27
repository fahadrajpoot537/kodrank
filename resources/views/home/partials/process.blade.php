@php
  $process = $c['process'] ?? [];
  $stepIcons = ['bi-search', 'bi-code-slash', 'bi-gear', 'bi-rocket-takeoff'];
  $stepArt = [
    '<svg viewBox="0 0 56 56" fill="none"><rect x="8" y="34" width="7" height="12" rx="1.5" fill="url(#wa1)"/><rect x="18" y="28" width="7" height="18" rx="1.5" fill="url(#wa1)"/><rect x="28" y="22" width="7" height="24" rx="1.5" fill="url(#wa1)"/><rect x="38" y="14" width="7" height="32" rx="1.5" fill="url(#wa1)"/><path d="M10 30 L22 24 L32 18 L44 10" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round"/><path d="M38 10 H46 V18" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round"/><defs><linearGradient id="wa1" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#F97316"/><stop offset="1" stop-color="#9A3412" stop-opacity=".45"/></linearGradient></defs></svg>',
    '<svg viewBox="0 0 56 56" fill="none"><path d="M28 16 V28 M16 40 H40 M16 40 V34 M28 40 V34 M40 40 V34" stroke="#9A3412" stroke-width="1.8"/><rect x="21" y="10" width="14" height="10" rx="2" fill="#C2410C" stroke="#EA580C"/><rect x="10" y="36" width="12" height="9" rx="2" fill="#9A3412" stroke="#EA580C"/><rect x="22" y="36" width="12" height="9" rx="2" fill="#9A3412" stroke="#EA580C"/><rect x="34" y="36" width="12" height="9" rx="2" fill="#9A3412" stroke="#EA580C"/></svg>',
    '<svg viewBox="0 0 56 56" fill="none"><rect x="10" y="12" width="36" height="24" rx="3" fill="#18181B" stroke="#71717A"/><rect x="13" y="15" width="30" height="18" rx="2" fill="#09090B"/><path d="M20 28 A8 8 0 0 1 36 28" stroke="#F97316" stroke-width="2.2"/><path d="M28 28 L34 22" stroke="#FB923C" stroke-width="1.8" stroke-linecap="round"/><circle cx="28" cy="28" r="1.8" fill="#F97316"/><rect x="8" y="38" width="40" height="5" rx="1.5" fill="#52525B"/><rect x="23" y="39" width="10" height="2" rx="1" fill="#27272A"/></svg>',
    '<svg viewBox="0 0 56 56" fill="none"><ellipse cx="16" cy="46" rx="6" ry="4" fill="#7C2D12" opacity=".55"/><ellipse cx="24" cy="44" rx="7" ry="5" fill="#9A3412" opacity=".65"/><ellipse cx="34" cy="46" rx="6" ry="4" fill="#7C2D12" opacity=".55"/><path d="M30 12 L38 28 L32 30 L34 40 L26 28 L30 26 Z" fill="#F97316"/><circle cx="32" cy="22" r="2" fill="#18181B"/><path d="M24 30 L20 36" stroke="#EA580C" stroke-width="2"/><path d="M34 32 L40 36" stroke="#EA580C" stroke-width="2"/></svg>',
  ];
@endphp
<section class="how-work-section" id="how-we-work">
  <span id="process" hidden></span>
  <div class="container">
    <div class="work-heading">
      @if(!empty($process['eyebrow']))
        <div class="work-label"><i class="bi bi-circle-fill"></i> {{ $process['eyebrow'] }}</div>
      @endif
      <h2>
        @if(!empty($process['title_html']))
          {!! $process['title_html'] !!}
        @else
          {{ $process['title'] ?? '' }}
        @endif
      </h2>
      @if(!empty($process['lede']))
        <p>{{ $process['lede'] }}</p>
      @endif
    </div>

    <div class="row g-4">
      @foreach($process['steps'] ?? [] as $i => $step)
        @php
          $iconImage = home_media_url($step['icon_image'] ?? '');
          $artImage = home_media_url($step['art_image'] ?? '');
        @endphp
        <div class="col-lg-3 col-md-6">
          <div class="work-card">
            <span class="phase-label">{{ $step['phase'] ?? ('PHASE '.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) }}</span>
            <div class="work-step">
              <div class="work-step-icon">
                @if($iconImage !== '')
                  <img src="{{ $iconImage }}" alt="{{ $step['icon_image_alt'] ?? '' }}">
                @else
                  <i class="bi {{ $step['icon'] ?? $stepIcons[$i % count($stepIcons)] }}"></i>
                @endif
              </div>
              <span class="work-step-number">{{ $step['step_label'] ?? ('STEP '.($step['num'] ?? str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT))) }}</span>
            </div>
            <h4>{{ $step['title'] ?? '' }}</h4>
            <p>{{ $step['body'] ?? '' }}</p>
            @if(!empty($step['tag']))
              <span class="work-link">{{ $step['tag'] }}</span>
            @endif
            <div class="work-art" aria-hidden="true">
              @if($artImage !== '')
                <img src="{{ $artImage }}" alt="{{ $step['art_image_alt'] ?? '' }}">
              @else
                {!! $stepArt[$i % count($stepArt)] !!}
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
