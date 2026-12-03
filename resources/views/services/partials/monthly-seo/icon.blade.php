@php
  $src = \App\Support\MonthlySeoKodrankContent::url($src ?? '');
  $paths = [
      'trend-up' => '<path d="M4 16l5-5 3 3 7-8"/><path d="M14 6h6v6"/>',
      'trend-down' => '<path d="M4 8l5 5 3-3 7 8"/><path d="M14 18h6v-6"/>',
      'key' => '<circle cx="8" cy="14" r="3.2"/><path d="M10.5 12.2L20 4l-2 4 2 1-3 3"/>',
      'eye' => '<path d="M2 12s4-6 10-6 10 6 10 6-4 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.4"/>',
      'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4.5l3 2"/>',
      'doc' => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h4"/>',
      'flat' => '<path d="M4 15h16"/><path d="M7 11l3 3 3-3 4 4"/>',
      'alert' => '<path d="M12 4l9 16H3z"/><path d="M12 10v4M12 17h.01"/>',
      'gear' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M18.4 5.6L17 7M7 17l-1.4 1.4"/>',
      'pen' => '<path d="M4 20l4-.8L19 8.2 15.8 5 4.8 16z"/><path d="M13.5 7.3l3.2 3.2"/>',
      'link' => '<path d="M10 13a5 5 0 0 0 7.1.4l1.5-1.5a5 5 0 0 0-7.1-7.1L10.2 6"/><path d="M14 11a5 5 0 0 0-7.1-.4l-1.5 1.5a5 5 0 0 0 7.1 7.1L13.8 18"/>',
      'chart' => '<path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 15v-3M12 15V8M16 15v-6"/>',
      'search' => '<circle cx="11" cy="11" r="6"/><path d="M16 16l4 4"/>',
      'check' => '<circle cx="12" cy="12" r="8"/><path d="M8.5 12.2l2.3 2.3 4.7-5"/>',
      'refresh' => '<path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 4v5h-5"/>',
      'target' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>',
      'tag' => '<path d="M4 12l8-8h7v7l-8 8z"/><circle cx="16" cy="8" r="1.2"/>',
      'user' => '<circle cx="12" cy="8" r="3"/><path d="M5 19c1.5-3 4-4.5 7-4.5S17.5 16 19 19"/>',
  ];
  $draw = $paths[$name ?? ''] ?? $paths['chart'];
@endphp
@if($src !== '')
  <img class="mk-svg" src="{{ $src }}" alt="">
@else
<svg class="mk-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $draw !!}</svg>
@endif
