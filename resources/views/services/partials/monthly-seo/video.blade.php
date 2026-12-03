@php
  $d = $s['video'] ?? [];
  $url = trim((string) ($d['video_url'] ?? ''));
  $cta = trim((string) ($d['cta_url'] ?? ''));
  if ($cta === '') $cta = $url !== '' ? $url : '#contact';
  $posterPath = trim((string) ($d['video_poster'] ?? ''));
  $poster = $posterPath === '' ? '' : (preg_match('#^(https?:)?//#i', $posterPath) ? $posterPath : asset(ltrim($posterPath, '/')));
  $embed = '';
  if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
      $embed = 'https://www.youtube.com/embed/'.$m[1];
  } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
      $embed = 'https://player.vimeo.com/video/'.$m[1];
  }
  $isFile = $embed === '' && $url !== '' && preg_match('~\.(mp4|webm|ogg|ogv)(\?.*)?$~i', $url);
  $fileSrc = $url;
  if ($isFile && ! preg_match('#^(https?:)?//#i', $url) && ! str_starts_with($url, 'data:')) {
      $fileSrc = asset(ltrim($url, '/'));
  }
@endphp
<section class="mk-sec mk-video">
  <div class="mk-wrap mk-video-grid">
    <div>
      @if(!empty($d['eyebrow']))<span class="mk-pill">{{ $d['eyebrow'] }}</span>@endif
      <h2 class="mk-h">{{ $d['title'] ?? '' }}</h2>
      @if(!empty($d['lede']))<p class="mk-lede">{{ $d['lede'] }}</p>@endif
      @if(!empty($d['cta_text']))
        <a class="mk-btn" href="{{ $cta }}" @if($url !== '' && $cta === $url) target="_blank" rel="noopener" @endif>{{ $d['cta_text'] }} <span>→</span></a>
      @endif
    </div>
    <div class="mk-vid">
      <div>
        <div class="mk-quote-mark">“</div>
        @if(!empty($d['quote']))<p>{{ $d['quote'] }}</p>@endif
        <div class="mk-vid-meta">
          @if(!empty($d['rating']))
            <div class="mk-stars"><svg class="mk-star" viewBox="0 0 20 20" aria-hidden="true"><path fill="currentColor" d="M10 1.6 12.5 7l6 .6-4.5 3.9 1.4 5.8L10 14.8 4.6 17.3 6 11.5 1.5 7.6 7.5 7 10 1.6z"/></svg><b>{{ $d['rating'] }}</b></div>
          @endif
          <div class="mk-vid-who">
            @if(!empty($d['name']))<b class="mk-name">{{ $d['name'] }}</b>@endif
            @if(!empty($d['role']))<div class="mk-role">{{ $d['role'] }}</div>@endif
          </div>
        </div>
      </div>
      <div class="mk-thumb">
        @if($embed !== '')
          <iframe src="{{ $embed }}" title="{{ $d['poster_label'] ?? 'Client video' }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        @elseif($isFile)
          <video controls playsinline @if($poster !== '') poster="{{ $poster }}" @endif>
            <source src="{{ $fileSrc }}">
          </video>
        @else
          @if($poster !== '')<img src="{{ $poster }}" alt="{{ $d['poster_label'] ?? '' }}">@endif
          <a class="mk-play" href="{{ $cta }}" @if($url !== '') target="_blank" rel="noopener" @endif aria-label="{{ $d['cta_text'] ?? 'Watch video' }}">▶</a>
        @endif
      </div>
    </div>
  </div>
</section>
