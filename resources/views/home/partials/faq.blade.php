@php $faq = $c['faq'] ?? []; @endphp
<section class="kr-faq" id="faq">
  <div class="kr-wrap">
    <div class="kr-center-head">
      @if(!empty($faq['eyebrow']))
        <div class="kr-pill"><i></i> {{ $faq['eyebrow'] }}</div>
      @endif
      <h2 style="margin-top:16px">
        @if(!empty($faq['title_html']))
          {!! $faq['title_html'] !!}
        @else
          {{ $faq['title'] ?? '' }}
        @endif
      </h2>
    </div>
    <div class="kr-faq-list">
      @foreach($faq['items'] ?? [] as $item)
        <article class="kr-faq-item">
          <button type="button">{{ $item['q'] ?? '' }} <i class="bi bi-plus-lg"></i></button>
          <div class="kr-faq-a">{{ $item['a'] ?? '' }}</div>
        </article>
      @endforeach
    </div>
  </div>
</section>
