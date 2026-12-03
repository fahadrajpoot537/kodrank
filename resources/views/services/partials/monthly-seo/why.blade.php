@php $d = $s['why'] ?? []; @endphp
<section class="mk-sec mk-why">
  <div class="mk-wrap mk-split">
    <div>
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      @php
        $mkTitle = e($d['title'] ?? '');
        $mkLock = e((string) ($d['title_lock'] ?? 'Beat One-and-Done Projects'));
        $mkEm = e((string) ($d['title_em'] ?? 'Beat One-and-Done'));
        if ($mkLock !== '' && str_contains($mkTitle, $mkLock)) {
            $mkInner = $mkLock;
            if ($mkEm !== '' && str_contains($mkInner, $mkEm)) {
                $mkInner = str_replace($mkEm, '<span class="mk-why-em">'.$mkEm.'</span>', $mkInner);
            }
            $mkTitle = str_replace($mkLock, '<span class="mk-nowrap">'.$mkInner.'</span>', $mkTitle);
        }
      @endphp
      <h2 class="mk-h">{!! $mkTitle !!}</h2>
      @if(!empty($d['body']))
        @php
          $mkBody = e($d['body']);
          $mkMark = e((string) ($d['body_hit'] ?? 'you pay once, then watch the results drain away.'));
          if ($mkMark !== '' && str_contains($mkBody, $mkMark)) {
              $mkBody = str_replace($mkMark, '<b class="mk-hit">'.$mkMark.'</b>', $mkBody);
          }
        @endphp
        <p class="mk-copy">{!! $mkBody !!}</p>
      @endif
      @if(!empty($d['body_2']))
        @php
          $mkBody2 = e($d['body_2']);
          $mkMark2 = e((string) ($d['body_2_hit'] ?? 'rankings hold, traffic keeps climbing, and SEO turns into your most predictable growth channel.'));
          if ($mkMark2 !== '' && str_contains($mkBody2, $mkMark2)) {
              $mkBody2 = str_replace($mkMark2, '<b class="mk-hit">'.$mkMark2.'</b>', $mkBody2);
          }
        @endphp
        <p class="mk-copy">{!! $mkBody2 !!}</p>
      @endif
    </div>
    <div class="mk-card">
      <div class="mk-why-art" aria-hidden="true">
        @if(!empty($d['art_image']))
          <img src="{{ asset(ltrim($d['art_image'], '/')) }}" alt="">
        @else
        <svg viewBox="0 0 180 120" fill="none">
          <rect x="6" y="10" width="112" height="82" rx="12" fill="#fff" stroke="#E2E8F0"/>
          <path d="M6 22a12 12 0 0 1 12-12h88a12 12 0 0 1 12 12v8H6v-8z" fill="#F1F5F3"/>
          <circle cx="20" cy="18" r="3" fill="#F47A1F"/>
          <circle cx="30" cy="18" r="3" fill="#F6A54E"/>
          <circle cx="40" cy="18" r="3" fill="#CD661A"/>
          <rect x="22" y="62" width="12" height="18" rx="2" fill="#F6A54E"/>
          <rect x="40" y="48" width="12" height="32" rx="2" fill="#F47A1F"/>
          <rect x="58" y="40" width="12" height="40" rx="2" fill="#CD661A"/>
          <rect x="76" y="52" width="12" height="28" rx="2" fill="#F47A1F"/>
          <circle cx="132" cy="78" r="16" fill="#fff" stroke="#0A1A22" stroke-width="3"/>
          <path d="M144 90l14 14" stroke="#0A1A22" stroke-width="4" stroke-linecap="round"/>
          <path d="M78 70c22-22 48-34 78-46" stroke="#F47A1F" stroke-width="4" stroke-linecap="round"/>
          <path d="M146 16l16 2-8 16" fill="#F47A1F"/>
        </svg>
        @endif
      </div>
      <div class="mk-card-top">
        <span>— {{ $d['card_label'] ?? '' }}</span>
        @if(!empty($d['card_badge']))<span class="mk-tag">{{ $d['card_badge'] }}</span>@endif
      </div>
      <h3>{{ $d['card_title'] ?? '' }}</h3>
      @foreach($d['items'] ?? [] as $item)
        <div class="mk-row">
          <span class="mk-ic">@include('services.partials.monthly-seo.icon', ['name' => \App\Support\MonthlySeoKodrankContent::icon($item['icon'] ?? '', ['gear', 'pen', 'link', 'chart'][$loop->index % 4]), 'src' => $item['icon_image'] ?? ''])</span>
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
