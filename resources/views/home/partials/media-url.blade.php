@php
  if (! function_exists('home_media_url')) {
      function home_media_url(?string $path, string $fallback = ''): string
      {
          $path = trim((string) $path);
          if ($path === '') {
              $path = $fallback;
          }
          if ($path === '') {
              return '';
          }
          if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
              return $path;
          }

          return asset(ltrim($path, '/'));
      }
  }
@endphp
