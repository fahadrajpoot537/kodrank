@php $reviews = $c['testimonials'] ?? []; @endphp
<section class="kr-reviews" id="reviews">
  <div class="kr-wrap">
    <div class="kr-center-head">
      @if(!empty($reviews['eyebrow']))
        <div class="kr-pill"><i></i> {{ $reviews['eyebrow'] }}</div>
      @endif
      <h2 style="margin-top:16px">{{ $reviews['title'] ?? '' }}</h2>
      @if(!empty($reviews['lede']))
        <p>{{ $reviews['lede'] }}</p>
      @endif
    </div>
    <div class="kr-review-stage">
      <div class="kr-review-grid">
        @foreach($reviews['items'] ?? [] as $t)
          @php
            $name = $t['name'] ?? '';
            $initials = trim((string) ($t['initials'] ?? ''));
            if ($initials === '') {
                $parts = preg_split('/\s+/', trim($name)) ?: [];
                foreach (array_slice($parts, 0, 2) as $part) {
                    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                }
            }
            $avatar = home_media_url($t['avatar_image'] ?? '');
          @endphp
          <article class="kr-review-card">
            <div class="kr-review-top">
              <span class="kr-quote"><i class="bi bi-quote"></i></span>
              <span class="kr-stars">{{ $t['stars'] ?? '★★★★★' }}</span>
            </div>
            <p>“{{ $t['quote'] ?? '' }}”</p>
            <div class="kr-author">
              @if($avatar !== '')
                <img src="{{ $avatar }}" alt="{{ $t['avatar_image_alt'] ?? $name }}">
              @else
                <span>{{ $initials }}</span>
              @endif
              <div><b>{{ $name }}</b><small>{{ $t['role'] ?? '' }}</small></div>
            </div>
          </article>
        @endforeach
      </div>
      <div class="kr-review-nav kr-m-only">
        <button type="button" class="kr-review-prev" aria-label="Previous review"><i class="bi bi-arrow-left"></i></button>
        <button type="button" class="kr-review-next" aria-label="Next review"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
    <div class="kr-dots">
      @foreach($reviews['items'] ?? [] as $i => $t)
        <i @if($i === 0) class="on" @endif></i>
      @endforeach
    </div>
  </div>
</section>
