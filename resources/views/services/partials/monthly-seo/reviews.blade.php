@php $d = $s['reviews'] ?? []; @endphp
<section class="mk-sec mk-reviews">
  <div class="mk-wrap">
    <div class="mk-center">
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{{ $d['title'] ?? '' }}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
    </div>
    <div class="mk-cards-5">
      @foreach($d['items'] ?? [] as $item)
        <article class="mk-review">
          <div class="mk-review-top">
            <span class="mk-av">❝</span>
            <span class="mk-stars">{{ $item['stars'] ?? '' }}</span>
          </div>
          <p>“{{ $item['quote'] ?? '' }}”</p>
          <div class="mk-who"><span class="mk-av">@if(\App\Support\MonthlySeoKodrankContent::url($item['avatar_image'] ?? '') !== '')<img src="{{ \App\Support\MonthlySeoKodrankContent::url($item['avatar_image']) }}" alt="">@else{{ $item['initials'] ?? '' }}@endif</span><span><b>{{ $item['name'] ?? '' }}</b>@if(!empty($item['role']))<span class="mk-role">{{ $item['role'] }}</span>@endif</span></div>
        </article>
      @endforeach
    </div>
  </div>
</section>
