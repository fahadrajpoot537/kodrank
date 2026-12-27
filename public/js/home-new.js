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

  function bindWorkStack(track) {
    if (!track) return;
    var cards = Array.prototype.slice.call(track.querySelectorAll('.kr-work-card'));
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var cardTop = 68;
    var cardHeight = 200;
    var peek = 14;
    var ticking = false;
    var listening = false;

    function clearScales() {
      cards.forEach(function (card) {
        card.style.removeProperty('transform');
      });
    }

    function measure() {
      var first = cards[0];
      if (!first) return;
      var cs = window.getComputedStyle(first);
      var top = parseFloat(cs.top);
      var gap = parseFloat(cs.marginBottom);
      cardTop = Number.isFinite(top) ? top : 68;
      cardHeight = first.offsetHeight || 200;
      peek = Number.isFinite(gap) && gap > 0 ? gap : 20;
    }

    function animate() {
      if (!krIsMobile() || reduceMotion) {
        clearScales();
        return;
      }
      var top = track.getBoundingClientRect().top;
      cards.forEach(function (card, i) {
        var scrolling = cardTop - top - i * (cardHeight + peek);
        if (scrolling > 0) {
          var scale = Math.max(0.94, (cardHeight - scrolling * 0.03) / cardHeight);
          card.style.setProperty('transform', 'scale(' + scale + ')');
        } else {
          card.style.removeProperty('transform');
        }
      });
    }

    function onScroll() {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        ticking = false;
        animate();
      });
    }

    function enable() {
      cards.forEach(function (card, i) {
        card.style.setProperty('--index0', String(i));
        card.classList.remove('is-active', 'is-exit-up', 'is-exit-down');
      });
      track.classList.remove('is-swipe');
      track.style.height = '';
      if (!krIsMobile()) {
        clearScales();
        if (listening) {
          window.removeEventListener('scroll', onScroll);
          listening = false;
        }
        return;
      }
      measure();
      if (!listening) {
        window.addEventListener('scroll', onScroll, { passive: true });
        listening = true;
      }
      animate();
    }

    cards.forEach(function (card) {
      card.querySelectorAll('img').forEach(function (img) {
        if (img.complete) return;
        img.addEventListener('load', function () {
          measure();
          animate();
        });
      });
    });

    enable();
    window.addEventListener('resize', enable);
    window.addEventListener('load', function () {
      measure();
      animate();
    });
  }

  bindWorkStack(document.querySelector('.kr-work-grid'));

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
