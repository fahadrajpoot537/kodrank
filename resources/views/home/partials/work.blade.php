@php $work = $c['work'] ?? []; @endphp
<section class="kr-results" id="results">
  <div class="kr-wrap">
    <div class="kr-head-split">
      <div>
        @if(!empty($work['eyebrow']))
          <div class="kr-eyebrow">{{ $work['eyebrow'] }}</div>
        @endif
        <h2>
          @if(!empty($work['title_html']))
            {!! $work['title_html'] !!}
          @else
            {{ $work['title'] ?? '' }}
          @endif
        </h2>
      </div>
      @if(!empty($work['lede']))
        <p class="kr-lede">{{ $work['lede'] }}</p>
      @endif
    </div>
    <div class="kr-work-grid">
      @foreach($work['cases'] ?? [] as $i => $case)
        @php
          $shot = home_media_url($case['image'] ?? '');
          $caseUrl = $case['url'] ?? ($case['cta_url'] ?? '/results');
        @endphp
        <article class="kr-work-card" style="--index0: {{ $i }}">
          <div class="kr-work-top">
            <span><span class="kr-work-ico"><i class="bi {{ $case['icon'] ?? 'bi-code-slash' }}"></i></span> {{ $case['tag'] ?? '' }}</span>
            <span class="kr-work-go"><i class="bi bi-arrow-up-right"></i></span>
          </div>
          <div class="kr-laptop">
            <div class="kr-laptop-screen">
              @if($shot !== '')
                <img class="kr-case-shot" src="{{ $shot }}" alt="{{ $case['image_alt'] ?? ($case['title'] ?? '') }}">
              @endif
            </div>
          </div>
          <div class="kr-laptop-base"></div>
          <h3>{{ $case['title'] ?? '' }}</h3>
          <p>{{ $case['body'] ?? '' }}</p>
          <div class="kr-work-foot">
            <div class="kr-metrics">
              @if(!empty($case['metric1_value']))
                <div><b>{{ $case['metric1_value'] }}</b><span>{{ $case['metric1_label'] ?? '' }}</span></div>
              @endif
              @if(!empty($case['metric2_value']))
                <div><b>{{ $case['metric2_value'] }}</b><span>{{ $case['metric2_label'] ?? '' }}</span></div>
              @endif
            </div>
            <a class="kr-case-btn" href="{{ $caseUrl }}">{{ $case['cta_text'] ?? 'View Case Study' }} <i class="bi bi-arrow-right"></i></a>
          </div>
        </article>
      @endforeach
    </div>
    <div class="kr-work-pager kr-m-only">
      @foreach($work['cases'] ?? [] as $i => $case)
        <i @if($i === 0) class="on" @endif></i>
      @endforeach
    </div>
  </div>
</section>
