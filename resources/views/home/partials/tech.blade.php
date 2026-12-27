@php
  $tech = $c['tech'] ?? [];
  $techBg = home_media_url($tech['background_image'] ?? '');
  $techArt = [
    'media/home/kr-tech-build.png',
    'media/home/kr-tech-platforms.png',
    'media/home/kr-tech-search.png',
  ];
@endphp
<section class="kr-tech" id="technologies" @if($techBg !== '') style="background-image:url('{{ $techBg }}')" @endif>
  <div class="kr-wrap">
    <div class="kr-head-split">
      <div>
        @if(!empty($tech['eyebrow']))
          <div class="kr-eyebrow">{{ $tech['eyebrow'] }}</div>
        @endif
        <h2>{{ $tech['title'] ?? '' }}</h2>
      </div>
      @if(!empty($tech['lede']))
        <p class="kr-lede">{{ $tech['lede'] }}</p>
      @endif
    </div>
    <div class="kr-tech-grid">
      @foreach($tech['columns'] ?? [] as $i => $col)
        @php $art = home_media_url($col['art_image'] ?? '', $techArt[$i] ?? ''); @endphp
        <article class="kr-tech-card">
          <div class="kr-tech-hd">
            <span>
              @if($i === 0)
                &lt;/&gt;
              @else
                <i class="bi {{ $col['icon'] ?? ($i === 1 ? 'bi-layers' : 'bi-graph-up') }}"></i>
              @endif
            </span>
            <h3>{{ $col['title'] ?? '' }}</h3>
          </div>
          <div class="kr-chips">
            @foreach($col['chips'] ?? [] as $chip)
              <span><i class="bi bi-check"></i> {{ is_array($chip) ? ($chip['label'] ?? '') : $chip }}</span>
            @endforeach
          </div>
          @if($art !== '')
            <img class="kr-tech-art" src="{{ $art }}" alt="{{ $col['art_image_alt'] ?? ($col['title'] ?? '') }}">
          @endif
        </article>
      @endforeach
    </div>
  </div>
</section>
