@php
  $phone = $c['site']['phone'] ?? '';
  $email = $c['site']['email'] ?? '';
  $telHref = $phone !== '' ? 'tel:' . preg_replace('/[^\d+]/', '', $phone) : '#';
  $auditUrl = $c['footer']['audit_url'] ?? '/contact';
  $auditText = $c['footer']['audit_text'] ?? 'Free Site Audit';
  if ($auditUrl === '' || $auditUrl === '#contact' || $auditUrl === '#') {
      $auditUrl = route('contact');
  } elseif (! str_starts_with($auditUrl, 'http') && ! str_starts_with($auditUrl, '#')) {
      $auditUrl = url($auditUrl);
  }
  $logoFile = ltrim((string) (($c['site']['logo'] ?? '') !== '' ? $c['site']['logo'] : 'logo.png'), '/');
  if ($logoFile === 'logo.png') { $logoFile = 'logo-nav.png'; }
  $socialIcons = [
    'facebook' => 'bi-facebook',
    'youtube' => 'bi-youtube',
    'instagram' => 'bi-instagram',
    'linkedin' => 'bi-linkedin',
  ];
@endphp
<footer class="kr-footer">
  <div class="kr-wrap">
    <div class="kr-footer-grid">
      <div>
        <a class="kr-brand" href="{{ route('home') }}">
          <img class="brand-logo" src="{{ asset($logoFile) }}" alt="{{ $c['site']['brand_name'] ?? 'KodRank' }}" width="168" height="40">
        </a>
        @if(!empty($c['footer']['blurb']))
          <p>{{ $c['footer']['blurb'] }}</p>
        @endif
        <div class="kr-socials">
          @foreach($c['footer']['social'] ?? [] as $social)
            @php $key = strtolower($social['label'] ?? ''); @endphp
            @continue(in_array($key, ['x', 'twitter'], true))
            <a href="{{ $social['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($key) }}">
              <i class="bi {{ $socialIcons[$key] ?? 'bi-link-45deg' }}"></i>
            </a>
          @endforeach
        </div>
      </div>
      @foreach($c['footer']['columns'] ?? [] as $col)
        @continue(strcasecmp($col['title'] ?? '', 'Industries') === 0)
        <div>
          <h4>{{ $col['title'] ?? '' }}</h4>
          @foreach($col['links'] ?? [] as $link)
            @php
              $label = strtolower(trim((string) ($link['label'] ?? '')));
            @endphp
            @continue(in_array($label, ['free site audit', 'contact', 'contact us'], true))
            <a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? '' }}</a>
          @endforeach
        </div>
      @endforeach
      <div>
        <h4>{{ $c['footer']['contact_title'] ?? 'Contact' }}</h4>
        @if($phone)
          <a href="{{ $telHref }}">{{ $phone }}</a>
        @endif
        @if($email)
          <a href="mailto:{{ $email }}">{{ $email }}</a>
        @endif
        <a class="kr-footer-cta" href="{{ $auditUrl }}">{{ $auditText }}</a>
      </div>
    </div>
    <div class="kr-footer-bottom">
      <span>{{ $c['site']['copyright'] ?? '' }}</span>
      <nav>
        <a href="/terms-and-conditions">{{ $c['footer']['terms_text'] ?? 'Terms & Conditions' }}</a>
        <a href="/privacy-policy">{{ $c['footer']['privacy_text'] ?? 'Privacy Policy' }}</a>
        <a href="{{ route('contact') }}">{{ $c['footer']['contact_link_text'] ?? 'Contact Us' }}</a>
      </nav>
    </div>
  </div>
</footer>
