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

  function cardStep(track, cardSelector) {
    var card = track.querySelector(cardSelector);
    if (!card) return track.clientWidth || 1;
    var style = window.getComputedStyle(track);
    var gap = parseFloat(style.columnGap || style.gap) || 0;
    return card.getBoundingClientRect().width + gap;
  }

  function bindCarousel(track, options) {
    if (!track) return;
    var cards = track.querySelectorAll(options.cardSelector);
    var dots = options.dots ? Array.prototype.slice.call(options.dots) : [];
    var index = 0;
    var ticking = false;

    function setIndex(i) {
      if (!cards.length) return;
      index = Math.max(0, Math.min(cards.length - 1, i));
      dots.forEach(function (dot, n) {
        dot.classList.toggle('on', n === index);
      });
    }

    function go(i) {
      if (!cards.length) return;
      var next = (i + cards.length) % cards.length;
      var step = cardStep(track, options.cardSelector);
      track.scrollTo({ left: next * step, behavior: 'smooth' });
      setIndex(next);
    }

    if (options.next) {
      options.next.addEventListener('click', function (e) {
        e.preventDefault();
        go(index + 1);
      });
    }
    if (options.prev) {
      options.prev.addEventListener('click', function (e) {
        e.preventDefault();
        go(index - 1);
      });
    }
    dots.forEach(function (dot, n) {
      dot.setAttribute('role', 'button');
      dot.setAttribute('tabindex', '0');
      dot.addEventListener('click', function () { go(n); });
      dot.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          go(n);
        }
      });
    });

    track.addEventListener('scroll', function () {
      if (!krIsMobile() || ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        var step = cardStep(track, options.cardSelector) || 1;
        setIndex(Math.round(track.scrollLeft / step));
        ticking = false;
      });
    }, { passive: true });
  }

  document.querySelectorAll('.kr-svc-grid').forEach(function (grid) {
    var mobile = grid.nextElementSibling;
    if (!mobile || !mobile.classList.contains('kr-svc-mobile')) return;
    bindCarousel(grid, {
      cardSelector: '.kr-svc-card',
      dots: mobile.querySelectorAll('.kr-svc-pager i'),
      next: mobile.querySelector('.kr-svc-next')
    });
  });

  bindCarousel(document.querySelector('.kr-work-grid'), {
    cardSelector: '.kr-work-card',
    dots: document.querySelectorAll('.kr-work-pager i')
  });

  bindCarousel(document.querySelector('.kr-review-grid'), {
    cardSelector: '.kr-review-card',
    dots: document.querySelectorAll('.kr-reviews .kr-dots i'),
    next: document.querySelector('.kr-review-next'),
    prev: document.querySelector('.kr-review-prev')
  });

  function fitHomeRecaptcha() {
    var wrap = document.querySelector('body.page-home-new .kr-form-card .kr-recaptcha');
    var widget = wrap && wrap.querySelector('.g-recaptcha');
    if (!wrap || !widget) return;
    var available = wrap.clientWidth || 304;
    var scale = Math.min(1, available / 304);
    widget.style.transformOrigin = 'left top';
    widget.style.transform = scale < 0.999 ? 'scale(' + scale + ')' : 'none';
    wrap.style.height = Math.ceil(78 * scale) + 'px';
  }

  fitHomeRecaptcha();
  window.addEventListener('resize', fitHomeRecaptcha);
  window.addEventListener('load', fitHomeRecaptcha);
  setTimeout(fitHomeRecaptcha, 400);
  setTimeout(fitHomeRecaptcha, 1200);
})();
