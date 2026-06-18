/* DigiOdonto — JS global enfileirado.
   TODOS os comportamentos interativos vivem aqui (não em <script> inline),
   porque otimizadores/cache no WP frequentemente bloqueiam JS inline.
   Cada init detecta seus próprios elementos => roda só na página que tem. */
(function () {
  var root = document.documentElement;

  /* Progressive enhancement do reveal: só ativa o estado escondido se o JS
     rodou E há IntersectionObserver. Sem JS => conteúdo visível por padrão. */
  var canIO = 'IntersectionObserver' in window;
  if (canIO) root.classList.add('bsx-anim');

  function $(s, c) { return (c || document).querySelector(s); }
  function $all(s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); }
  function showAll(els) { for (var i = 0; i < els.length; i++) els[i].classList.add('is-visible'); }

  /* ---------------- Menu mobile (burger / drawer) ---------------- */
  function initDrawer() {
    var burger = document.getElementById('site-burger');
    var drawer = document.getElementById('mobile-drawer');
    var backdrop = document.getElementById('mobile-drawer-backdrop');
    if (!burger || !drawer) return;
    function open() {
      drawer.classList.add('is-open');
      root.classList.add('is-drawer-open');
      drawer.setAttribute('aria-hidden', 'false');
      burger.setAttribute('aria-expanded', 'true');
    }
    function close() {
      drawer.classList.remove('is-open');
      root.classList.remove('is-drawer-open');
      drawer.setAttribute('aria-hidden', 'true');
      burger.setAttribute('aria-expanded', 'false');
    }
    burger.addEventListener('click', function () {
      drawer.classList.contains('is-open') ? close() : open();
    });
    if (backdrop) backdrop.addEventListener('click', close);
    $all('[data-close]', drawer).forEach(function (el) { el.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) close();
    });
  }

  /* ---------------- Scroll reveal (fade-up) ---------------- */
  function initReveal() {
    var els = document.querySelectorAll('[data-reveal]');
    if (!els.length) return;
    if (!canIO) { showAll(els); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    for (var i = 0; i < els.length; i++) io.observe(els[i]);
  }

  /* ---------------- Header: sticky hide/show + tema claro/escuro + scroll-spy ----------------
     Sticky é universal. O "tema" (is-light) depende das seções de cada página:
     - home (tem .hero): is-light quando SOBRE seções claras (.about/.areas/.blog) + scroll-spy
     - demais páginas: is-light quando NÃO há seção escura interseccionando
       (união dos seletores escuros de todas as páginas; só os presentes contam). */
  function initHeader() {
    var header = document.getElementById('site-header');
    if (!header) return;

    var lastY = window.scrollY, ticking = false;
    function onScroll() {
      var y = window.scrollY;
      if (Math.abs(y - lastY) < 6) { ticking = false; return; }
      header.classList.toggle('is-scrolled', y > 24);
      if (y > lastY && y > 120) header.classList.add('is-hidden');
      else header.classList.remove('is-hidden');
      lastY = y; ticking = false;
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
    }, { passive: true });

    if (!canIO) return;

    if ($('.hero')) {
      /* HOME — modelo "seções claras" */
      var lightSections = $all('.about, .areas, .blog');
      if (lightSections.length) {
        var lit = new Set();
        var themeIo = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) lit.add(e.target); else lit.delete(e.target);
          });
          header.classList.toggle('is-light', lit.size > 0);
        }, { rootMargin: '-80px 0px -55% 0px', threshold: 0 });
        lightSections.forEach(function (s) { themeIo.observe(s); });
      }
      /* scroll-spy — só para links âncora (#...) p/ não quebrar com URLs absolutas */
      var hero = $('.hero');
      var spyMap = [];
      $all('.site-nav__link').forEach(function (link) {
        var href = link.getAttribute('href') || '';
        if (href.charAt(0) !== '#') return;
        var sec = href === '#' ? hero : document.querySelector(href);
        if (sec) spyMap.push({ link: link, section: sec });
      });
      if (spyMap.length) {
        var spyIo = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              spyMap.forEach(function (m) { m.link.classList.toggle('is-active', m.section === entry.target); });
            }
          });
        }, { rootMargin: '-40% 0px -55% 0px', threshold: 0 });
        spyMap.forEach(function (m) { spyIo.observe(m.section); });
      }
    } else {
      /* DEMAIS PÁGINAS — modelo "seções escuras" (união; só as presentes existem) */
      var darkSections = $all([
        '.sobre-stats', '.sobre-solutions', '.sobre-esp',
        '.land-icons', '.land-cases',
        '.single-hero', '.blog-hero', '.blog-mat',
        '.legal-hero', '.arch-hero',
        '.cta', '.site-footer'
      ].join(','));
      if (darkSections.length) {
        var darkSet = new Set();
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) darkSet.add(e.target); else darkSet.delete(e.target);
          });
          header.classList.toggle('is-light', darkSet.size === 0);
        }, { rootMargin: '-80px 0px -55% 0px', threshold: 0 });
        darkSections.forEach(function (s) { io.observe(s); });
      }
    }
  }

  /* ---------------- HOME — carrossel de soluções (setas) ---------------- */
  function initSolutionsCarousel() {
    var scroller = $('.solutions__scroller');
    var prev = $('.sol-arrow--prev');
    var next = $('.sol-arrow--next');
    if (!scroller || !prev || !next) return;
    var STEP = 384 + 32;
    function update() {
      var atStart = scroller.scrollLeft <= 4;
      var atEnd = scroller.scrollLeft + scroller.clientWidth >= scroller.scrollWidth - 4;
      prev.classList.toggle('is-disabled', atStart);
      next.classList.toggle('is-disabled', atEnd);
    }
    prev.addEventListener('click', function () { scroller.scrollBy({ left: -STEP, behavior: 'smooth' }); });
    next.addEventListener('click', function () { scroller.scrollBy({ left: STEP, behavior: 'smooth' }); });
    scroller.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* ---------------- SOBRE — scroller drag-to-scroll ---------------- */
  function initSobreDrag() {
    var scroller = $('.sobre-solutions__scroller');
    if (!scroller) return;
    var isDown = false, startX = 0, startScroll = 0, moved = 0;
    scroller.addEventListener('pointerdown', function (e) {
      isDown = true; moved = 0; startX = e.clientX; startScroll = scroller.scrollLeft;
      // captura só ao arrastar (senão o click dos cards vai pro scroller, não pro card)
    });
    scroller.addEventListener('pointermove', function (e) {
      if (!isDown) return;
      var dx = e.clientX - startX; moved = Math.abs(dx);
      if (moved > 4) {
        scroller.classList.add('is-dragging');
        try { scroller.setPointerCapture(e.pointerId); } catch (_) {}
      }
      scroller.scrollLeft = startScroll - dx;
    });
    function end(e) {
      if (!isDown) return;
      isDown = false;
      try { scroller.releasePointerCapture(e.pointerId); } catch (_) {}
      setTimeout(function () { scroller.classList.remove('is-dragging'); }, 50);
    }
    scroller.addEventListener('pointerup', end);
    scroller.addEventListener('pointercancel', end);
    scroller.addEventListener('pointerleave', end);
    scroller.addEventListener('click', function (e) {
      if (moved > 4) { e.preventDefault(); e.stopPropagation(); }
    }, true);
  }

  /* ---------------- RESULTADOS — carrossel de depoimentos (slider + setas + dots) ---------------- */
  function initTestimonialsCarousel() {
    var track = document.getElementById('bsxTestimTrack');
    var dotsBox = document.getElementById('bsxTestimDots');
    if (!track || !dotsBox) return;
    var cards = $all('.testimonials__card', track);
    var prev = $('.testimonials__arrow--prev');
    var next = $('.testimonials__arrow--next');
    var GAP = 32;
    var dots = [];

    function cardStep() { var c = cards[0]; return c ? c.getBoundingClientRect().width + GAP : 312; }
    function maxScroll() { return Math.max(0, track.scrollWidth - track.clientWidth); }
    function pageCount() { return Math.max(1, Math.round(maxScroll() / cardStep()) + 1); }
    function currentIndex() {
      var m = maxScroll();
      if (m <= 1) return 0;
      if (track.scrollLeft >= m - 2) return pageCount() - 1;
      return Math.min(pageCount() - 1, Math.max(0, Math.round(track.scrollLeft / cardStep())));
    }
    function buildDots() {
      var n = pageCount();
      dotsBox.innerHTML = '';
      dots = [];
      for (var i = 0; i < n; i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'testimonials__dot';
        b.setAttribute('role', 'tab');
        b.setAttribute('aria-label', 'Ir para o slide ' + (i + 1));
        (function (idx) { b.addEventListener('click', function () { goTo(idx); }); })(i);
        dotsBox.appendChild(b);
        dots.push(b);
      }
    }
    function goTo(idx) {
      var target = Math.max(0, Math.min(idx * cardStep(), maxScroll()));
      track.scrollTo({ left: target, behavior: 'smooth' });
    }
    function sync() {
      var idx = currentIndex();
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === idx);
        d.setAttribute('aria-selected', i === idx ? 'true' : 'false');
      });
      if (prev) prev.disabled = track.scrollLeft <= 2;
      if (next) next.disabled = track.scrollLeft >= maxScroll() - 2;
    }
    if (prev) prev.addEventListener('click', function () {
      if (prev.disabled) return;
      goTo(Math.round(track.scrollLeft / cardStep()) - 1);
    });
    if (next) next.addEventListener('click', function () {
      if (next.disabled) return;
      goTo(Math.round(track.scrollLeft / cardStep()) + 1);
    });

    var isDown = false, moved = false, startX = 0, startScroll = 0;
    track.addEventListener('pointerdown', function (e) {
      isDown = true; moved = false; startX = e.clientX; startScroll = track.scrollLeft;
      // NÃO captura o ponteiro aqui: setPointerCapture redireciona o 'click' p/ o
      // track e o play do card (filho) nunca dispara. Só captura ao arrastar.
    });
    track.addEventListener('pointermove', function (e) {
      if (!isDown) return;
      if (Math.abs(e.clientX - startX) > 4 && !moved) {
        moved = true;
        try { track.setPointerCapture(e.pointerId); } catch (_) {}
      }
      if (moved) track.scrollLeft = startScroll - (e.clientX - startX);
    });
    function up(e) { isDown = false; try { track.releasePointerCapture(e.pointerId); } catch (_) {} }
    track.addEventListener('pointerup', up);
    track.addEventListener('pointercancel', up);
    track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);

    track.addEventListener('scroll', sync, { passive: true });

    var rt = null;
    window.addEventListener('resize', function () {
      clearTimeout(rt);
      rt = setTimeout(function () { buildDots(); sync(); }, 150);
    });

    buildDots();
    sync();
  }

  /* ---------------- RESULTADOS — play do vídeo do depoimento ----------------
     Aceita YouTube, Vimeo (vira <iframe> embed) e arquivo direto .mp4/.webm
     (vira <video>). O link vem do campo "Link do vídeo" do depoimento. */
  function ytVimeoEmbed(url) {
    var yt = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|v\/)|youtu\.be\/)([\w-]{11})/i);
    if (yt) return 'https://www.youtube.com/embed/' + yt[1] + '?autoplay=1&rel=0&playsinline=1&modestbranding=1';
    var vm = url.match(/(?:player\.)?vimeo\.com\/(?:video\/)?(\d+)/i);
    if (vm) return 'https://player.vimeo.com/video/' + vm[1] + '?autoplay=1';
    return null;
  }
  function initTestimonialsVideo() {
    var cards = $all('.testimonials__card');
    if (!cards.length) return;
    function clearCard(c) {
      var m = c.querySelector('.testimonials__video');
      if (m) { if (m.tagName === 'VIDEO') { try { m.pause(); } catch (_) {} } m.remove(); }
      c.classList.remove('is-playing');
    }
    function stopAll(except) { cards.forEach(function (c) { if (c !== except) clearCard(c); }); }

    cards.forEach(function (card) {
      card.addEventListener('click', function () {
        var url = (card.getAttribute('data-video') || '').trim();
        if (!url || url === '#') return;
        var existing = card.querySelector('.testimonials__video');
        if (existing) {
          if (existing.tagName === 'VIDEO') {           // mp4: pausa/despausa
            if (existing.paused) { stopAll(card); existing.play(); }
            else existing.pause();
          } else {                                       // iframe: clicar de novo fecha
            clearCard(card);
          }
          return;
        }
        stopAll(card);
        var embed = ytVimeoEmbed(url);
        if (embed) {
          var f = document.createElement('iframe');
          f.className = 'testimonials__video';
          f.src = embed;
          f.setAttribute('allow', 'autoplay; fullscreen; encrypted-media; picture-in-picture');
          f.setAttribute('allowfullscreen', '');
          f.setAttribute('frameborder', '0');
          card.insertBefore(f, card.querySelector('.testimonials__play'));
          card.classList.add('is-playing');
        } else {
          var v = document.createElement('video');
          v.className = 'testimonials__video';
          v.src = url;
          v.setAttribute('playsinline', '');
          v.controls = true;                             // controles nativos p/ arquivo
          card.insertBefore(v, card.querySelector('.testimonials__play'));
          v.addEventListener('ended', function () { clearCard(card); });
          card.classList.add('is-playing');
          v.play();
        }
      });
    });
  }

  /* ---------------- BLOG — filtros + busca + paginação via AJAX + dropdowns ----------------
     Config (admin-ajax URL + nonce) vem por data-attrs no #blogGrid (NÃO inline script). */
  function initBlog() {
    var grid = document.getElementById('blogGrid');
    if (!grid) return;
    var ajaxUrl = grid.getAttribute('data-ajax');
    var nonce = grid.getAttribute('data-nonce');
    if (!ajaxUrl || !nonce) return;
    var pagerWrap = document.getElementById('blogPager');
    var search = document.getElementById('blogSearch');
    var state = { cat: '', sort: 'recent', q: '', page: 1 };
    var reqId = 0;

    function load() {
      var my = ++reqId;
      grid.style.opacity = '0.4';
      var body = new URLSearchParams();
      body.set('action', 'bsx_blog_filter');
      body.set('nonce', nonce);
      body.set('page', state.page);
      body.set('cat', state.cat);
      body.set('sort', state.sort);
      body.set('q', state.q);
      fetch(ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (my !== reqId) return;
          grid.style.opacity = '';
          if (res && res.success) {
            grid.innerHTML = res.data.grid;
            if (pagerWrap) pagerWrap.innerHTML = res.data.pager;
          }
        })
        .catch(function () { grid.style.opacity = ''; });
    }
    function reset() { state.page = 1; load(); }

    var dds = $all('.blog-dd');
    function closeAll(except) {
      dds.forEach(function (dd) {
        if (dd === except) return;
        dd.classList.remove('is-open');
        dd.querySelector('[data-dd-toggle]').setAttribute('aria-expanded', 'false');
      });
    }
    dds.forEach(function (dd) {
      var toggle = dd.querySelector('[data-dd-toggle]');
      var label = dd.querySelector('[data-dd-label]');
      var defaultLabel = label.textContent;
      var kind = dd.getAttribute('data-dd');
      toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = dd.classList.contains('is-open');
        closeAll(dd);
        dd.classList.toggle('is-open', !open);
        toggle.setAttribute('aria-expanded', String(!open));
      });
      dd.querySelectorAll('[role="option"]').forEach(function (opt) {
        opt.addEventListener('click', function () {
          dd.querySelectorAll('[role="option"]').forEach(function (o) { o.classList.remove('is-active'); });
          opt.classList.add('is-active');
          var val = opt.getAttribute('data-value');
          if (kind === 'cat') { state.cat = val; label.textContent = val ? opt.textContent : defaultLabel; }
          else { state.sort = val || 'recent'; label.textContent = opt.textContent; }
          dd.classList.remove('is-open');
          toggle.setAttribute('aria-expanded', 'false');
          reset();
        });
      });
    });
    document.addEventListener('click', function () { closeAll(null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(null); });

    if (search) {
      var t;
      search.addEventListener('input', function () { state.q = search.value; clearTimeout(t); t = setTimeout(reset, 350); });
      var f = search.closest('form'); if (f) f.addEventListener('submit', function (e) { e.preventDefault(); reset(); });
    }

    if (pagerWrap) {
      pagerWrap.addEventListener('click', function (e) {
        var a = e.target.closest('.blog-pager__num');
        if (!a) return;
        e.preventDefault();
        var p = parseInt(a.getAttribute('data-page'), 10);
        if (!p || p === state.page) return;
        state.page = p;
        load();
        var sec = $('.blog-all');
        if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
  }

  var INITS = [
    initDrawer, initReveal, initHeader, initSolutionsCarousel,
    initSobreDrag, initTestimonialsCarousel, initTestimonialsVideo, initBlog
  ];

  function init() {
    /* cada init isolado: se um lançar, os outros ainda rodam */
    for (var i = 0; i < INITS.length; i++) {
      try { INITS[i](); }
      catch (e) { if (INITS[i] === initReveal) showAll(document.querySelectorAll('[data-reveal]')); }
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
