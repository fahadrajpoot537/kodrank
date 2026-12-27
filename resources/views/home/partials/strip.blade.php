<section class="technology-bar">
  <div class="container">
    <div class="technology-list">
      @foreach($c['strip']['items'] ?? [] as $item)
        <span>{{ $item }}</span>
      @endforeach
    </div>
  </div>
</section>
