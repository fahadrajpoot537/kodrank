@php $d = $s['pricing'] ?? []; @endphp
<section class="mk-sec mk-pricing {{ \App\Support\MonthlySeoKodrankContent::url($d['check_image'] ?? '') !== '' ? 'has-check' : '' }}" id="pricing" @if(\App\Support\MonthlySeoKodrankContent::url($d['check_image'] ?? '') !== '') style="--mk-check:url('{{ \App\Support\MonthlySeoKodrankContent::url($d['check_image']) }}')" @endif>
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<div class="mk-kicker">{{ $d['eyebrow'] }}</div>@endif
      <h2 class="mk-h">{!! preg_replace('/<br\s*\/?>/i', '<span class="mk-br"></span>', (string) ($d['title'] ?? '')) !!}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
    </div>
    <div class="mk-cards-3">
      @foreach($d['plans'] ?? [] as $plan)
        <article class="mk-plan {{ !empty($plan['badge']) ? 'is-hot' : '' }}">
          @if(!empty($plan['badge']))<span class="mk-badge">{{ $plan['badge'] }}</span>@endif
          <div class="mk-plan-side">
            <div class="mk-kicker">{{ $plan['name'] ?? '' }}</div>
            <div class="mk-price">{{ $plan['price'] ?? '' }}@if(!empty($plan['price_suffix']))<small>{{ $plan['price_suffix'] }}</small>@endif</div>
          </div>
          @if(!empty($plan['summary']))<p class="mk-sum">{{ $plan['summary'] }}</p>@endif
          <ul>
            @foreach($plan['features'] ?? [] as $feature)
              <li>{{ is_array($feature) ? ($feature['text'] ?? '') : $feature }}</li>
            @endforeach
          </ul>
          @if(!empty($plan['cta_text']))
            <a class="mk-plan-cta" href="{{ $plan['cta_url'] ?? '#contact' }}">{{ $plan['cta_text'] }} →</a>
          @endif
        </article>
      @endforeach
    </div>
    @if(!empty($d['footnote']))<p class="mk-foot">{{ $d['footnote'] }}</p>@endif
  </div>
</section>
