(function () {
  document.querySelectorAll('.kr-faq-item button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.parentElement;
      var open = item.classList.contains('open');
      document.querySelectorAll('.kr-faq-item').forEach(function (el) {
        el.classList.remove('open');
        var icon = el.querySelector('button i');
        if (icon) icon.className = 'bi bi-plus-lg';
      });
      if (!open) {
        item.classList.add('open');
        var icon = btn.querySelector('i');
        if (icon) icon.className = 'bi bi-dash-lg';
      }
    });
  });

  function krIsMobile() {
    return window.matchMedia('(max-width: 767px)').matches;
  }

  document.querySelectorAll('.kr-svc-grid').forEach(function (grid) {
    var mobile = grid.parentElement.querySelector('.kr-svc-mobile');
    if (!mobile) return;
    var cards = grid.querySelectorAll('.kr-svc-card');
    var dots = mobile.querySelectorAll('.kr-svc-pager i');
    var next = mobile.querySelector('.kr-svc-next');
    var index = 0;
    function show(i) {
      if (!cards.length) return;
      index = (i + cards.length) % cards.length;
      cards[index].scrollIntoView({ behavior: 'smooth', inline: 'start', block: 'nearest' });
      dots.forEach(function (dot, n) { dot.classList.toggle('on', n === index); });
    }
    if (next) next.addEventListener('click', function () { show(index + 1); });
    grid.addEventListener('scroll', function () {
      if (!krIsMobile() || !cards[0]) return;
      var w = cards[0].getBoundingClientRect().width + 10;
      var i = Math.round(grid.scrollLeft / w);
      dots.forEach(function (dot, n) { dot.classList.toggle('on', n === i); });
      index = i;
    });
  });

  var workCards = document.querySelectorAll('.kr-work-card');
  var workDots = document.querySelectorAll('.kr-work-pager i');
  var workIndex = 0;
  function showWork(i) {
    if (!workCards.length) return;
    workIndex = (i + workCards.length) % workCards.length;
    workCards.forEach(function (card, n) { card.classList.toggle('is-active', n === workIndex); });
    workDots.forEach(function (dot, n) { dot.classList.toggle('on', n === workIndex); });
  }
  if (workCards.length) {
    showWork(0);
    workDots.forEach(function (dot, n) {
      dot.addEventListener('click', function () { showWork(n); });
    });
  }

  var reviewCards = document.querySelectorAll('.kr-review-card');
  var reviewDots = document.querySelectorAll('.kr-reviews .kr-dots i');
  var reviewIndex = 0;
  function showReview(i) {
    if (!reviewCards.length) return;
    reviewIndex = (i + reviewCards.length) % reviewCards.length;
    reviewCards.forEach(function (card, n) { card.classList.toggle('is-active', n === reviewIndex); });
    reviewDots.forEach(function (dot, n) { dot.classList.toggle('on', n === reviewIndex); });
  }
  if (reviewCards.length) {
    showReview(0);
    var prev = document.querySelector('.kr-review-prev');
    var next = document.querySelector('.kr-review-next');
    if (prev) prev.addEventListener('click', function () { showReview(reviewIndex - 1); });
    if (next) next.addEventListener('click', function () { showReview(reviewIndex + 1); });
  }
})();
