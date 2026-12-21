/* RICNES World Records: slider, menú, formularios a WhatsApp, botón de pago y animaciones. */
(function () {
  var CFG = window.RICNES || {};
  var WA = CFG.wa || '';
  function openWA(msg) {
    var a = document.createElement('a');
    a.href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(msg);
    a.target = '_blank'; a.rel = 'noopener';
    document.body.appendChild(a); a.click(); a.remove();
  }
  function $(s) { return document.querySelector(s); }
  function $$(s) { return [].slice.call(document.querySelectorAll(s)); }
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches && !/[?&]motion\b/.test(location.search);

  /* ---- Slider ---- */
  var slides = $$('.slide'), dots = $('.sl-dots'), cur = 0, timer;
  if (slides.length > 1 && dots) {
    slides.forEach(function (s, i) { var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Diapositiva ' + (i + 1)); if (!i) b.className = 'on'; b.onclick = function () { go(i, true); }; dots.appendChild(b); });
    var go = function (i, user) {
      slides[cur].classList.remove('on'); slides[cur].setAttribute('aria-hidden', 'true'); dots.children[cur].className = '';
      cur = (i + slides.length) % slides.length;
      slides[cur].classList.add('on'); slides[cur].removeAttribute('aria-hidden'); dots.children[cur].className = 'on';
      if (user) restart();
    };
    var restart = function () { clearInterval(timer); if (!reduce) timer = setInterval(function () { go(cur + 1); }, 6500); };
    $('.sl-prev').onclick = function () { go(cur - 1, true); };
    $('.sl-next').onclick = function () { go(cur + 1, true); };
    var slider = $('.slider');
    slider.addEventListener('mouseenter', function () { clearInterval(timer); }); slider.addEventListener('mouseleave', restart);
    var tx = null; slider.addEventListener('touchstart', function (e) { tx = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function (e) { if (tx === null) return; var d = e.changedTouches[0].clientX - tx; if (Math.abs(d) > 50) go(cur + (d < 0 ? 1 : -1), true); tx = null; });
    restart();
  }

  /* ---- Desplegable y buscador ---- */
  var drop = $('#cat-drop');
  if (drop) {
    drop.addEventListener('click', function (e) { if (e.target.tagName === 'A') drop.open = false; });
    document.addEventListener('click', function (e) { if (!drop.contains(e.target)) drop.open = false; });
  }
  var map = [['reto', 'reto21'], ['balón', 'reto21'], ['balon', 'reto21'], ['alianza', 'alianza'], ['video', 'videos'], ['oferta', 'videos'], ['ranking', 'noticias'], ['pago', 'certificaciones'], ['pagar', 'certificaciones'], ['toga', 'togadom'], ['grado', 'togadom'], ['rumba', 'rumba'], ['baile', 'rumba'], ['dj', 'rumba'], ['mundial', 'mundial'], ['deporte', 'mundial'], ['futbol', 'mundial'], ['fútbol', 'mundial'], ['certific', 'certificaciones'], ['precio', 'certificaciones'], ['combo', 'combos'], ['aliado', 'combos'], ['torta', 'combos'], ['corresponsal', 'corresponsales'], ['inscrib', 'corresponsales'], ['desaf', 'corresponsales'], ['funda', 'mision'], ['misi', 'mision'], ['visi', 'mision'], ['quien', 'quienes'], ['quién', 'quienes'], ['historia', 'historia'], ['jorge', 'historia'], ['noticia', 'noticias'], ['contact', 'contacto'], ['whatsapp', 'contacto'], ['correo', 'contacto']];
  var search = $('#search');
  if (search && CFG.front) {
    search.addEventListener('submit', function (e) {
      var q = $('#q').value.trim().toLowerCase(); if (!q) { e.preventDefault(); return; }
      var hit = map.find(function (m) { return q.indexOf(m[0]) > -1; });
      var target = hit ? document.getElementById(hit[1]) : null;
      if (!target) { $$('main [id]').some(function (s) { if (s.textContent.toLowerCase().indexOf(q) > -1) { target = s; return true; } }); }
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' }); }
    });
  }

  /* ---- Menú activo y cabecera ---- */
  var head = $('#site-head'), links = $$('#menu a, .mob-bar a');
  var secs = links.map(function (a) { return a.hash && a.pathname === location.pathname ? document.getElementById(a.hash.slice(1)) : null; }).filter(Boolean);
  function activeNav() {
    var y = scrollY + innerHeight * .3, id = '';
    secs.forEach(function (s) { if (s.getBoundingClientRect().top + scrollY <= y) id = s.id; });
    links.forEach(function (a) { a.classList.toggle('active', !!id && a.hash === '#' + id && a.pathname === location.pathname); });
    if (head) { head.classList.toggle('scrolled', scrollY > 10); head.classList.toggle('compact', scrollY > 320); }
  }

  /* ---- Copiar ---- */
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var el = document.getElementById(b.dataset.copy), txt = el.textContent.trim();
      function sel() { var r = document.createRange(); r.selectNodeContents(el); var s = getSelection(); s.removeAllRanges(); s.addRange(r); b.textContent = 'Seleccionado'; }
      try { navigator.clipboard.writeText(txt).then(function () { b.textContent = 'Copiado'; }, sel); } catch (e) { sel(); }
      setTimeout(function () { b.textContent = 'Copiar'; }, 2200);
    });
  });

  /* ---- WhatsApp directo ---- */
  $$('[data-wa]').forEach(function (b) { b.addEventListener('click', function () { openWA('Hola RICNES World Records. Quiero solicitar: ' + b.dataset.wa + '.'); }); });

  /* ---- Pagar ---- */
  var pay = $('#pay'), payWhat = $('#pay-what'), payItem = '';
  if (pay) {
    $$('[data-pay]').forEach(function (b) {
      b.addEventListener('click', function () {
        payItem = b.dataset.pay; payWhat.textContent = payItem;
        if (pay.showModal) pay.showModal(); else openWA('Hola RICNES World Records. Quiero pagar: ' + payItem + '.');
      });
    });
    pay.addEventListener('click', function (e) { if (e.target === pay || e.target.hasAttribute('data-close')) pay.close(); });
    $('#pay-wa').addEventListener('click', function () { openWA('Hola RICNES World Records. Quiero pagar o envío el comprobante de: ' + payItem + '.'); pay.close(); });
  }

  /* ---- Filtro COMBOS ---- */
  var fbtns = $$('#ally-filter button'), allies = $$('#ally-grid .ally');
  fbtns.forEach(function (b) {
    b.addEventListener('click', function () {
      fbtns.forEach(function (x) { x.classList.toggle('on', x === b); });
      allies.forEach(function (a) { a.hidden = !(b.dataset.f === 'all' || (a.dataset.c || '').split(' ').indexOf(b.dataset.f) > -1); a.classList.add('in'); });
    });
  });

  /* ---- Formularios a WhatsApp ---- */
  var form = $('#join');
  if (form) {
    var err = $('#f-err');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var f = form.elements, missing = ['name', 'city', 'country'].filter(function (k) { return !f[k].value.trim(); });
      if (missing.length) { err.textContent = 'Completa tu nombre, ciudad natal y país para enviar.'; f[missing[0]].focus(); return; }
      err.textContent = '';
      openWA('Hola RICNES World Records. Quiero inscribirme como corresponsal.\nNombre: ' + f.name.value.trim() + '\nCategoría: ' + f.cat.value + '\nCiudad natal: ' + f.city.value.trim() + '\nPaís: ' + f.country.value.trim() + '\nRécord de interés: ' + f.reto.value);
    });
  }
  var cf = $('#contact-form');
  if (cf) {
    var cerr = $('#c-err');
    cf.addEventListener('submit', function (e) {
      e.preventDefault(); var f = cf.elements;
      if (!f.name.value.trim()) { cerr.textContent = 'Escribe tu nombre para enviar.'; f.name.focus(); return; }
      if (!f.msg.value.trim()) { cerr.textContent = 'Escribe tu mensaje para enviar.'; f.msg.focus(); return; }
      cerr.textContent = '';
      openWA('Hola RICNES World Records. Soy ' + f.name.value.trim() + '.\nMotivo: ' + f.motive.value + '\n' + f.msg.value.trim());
    });
  }
  var nl = $('#nl-form');
  if (nl) {
    nl.addEventListener('submit', function (e) {
      e.preventDefault(); var v = $('#nl-email').value.trim(), m = $('#nl-msg');
      if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)) { m.textContent = 'Escribe un correo válido, por ejemplo nombre@correo.com.'; return; }
      m.textContent = 'Te abrimos WhatsApp para confirmar tu suscripción.';
      openWA('Hola RICNES World Records. Quiero recibir las convocatorias en mi correo: ' + v);
    });
  }

  /* ---- Animaciones al hacer scroll ---- */
  var bar = document.createElement('div'); bar.className = 'progress'; document.body.appendChild(bar);
  function countUp(el) {
    var m = /^(\d{1,3})(.*)$/.exec(el.dataset.final); if (!m) return;
    var n = +m[1], rest = m[2], t0 = null;
    function step(t) { t0 = t0 || t; var p = Math.min((t - t0) / 1400, 1); el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3))) + rest; if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  }
  if (!reduce && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target; el.classList.add('in'); io.unobserve(el);
        if (el._count) countUp(el._count);
        setTimeout(function () { el.style.transitionDelay = ''; }, 1600);
      });
    }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
    var seen = new Set();
    var add = function (el, cls, delay) {
      if (!el || seen.has(el)) return; seen.add(el);
      if (el.getBoundingClientRect().top < innerHeight * .92) return;
      el.classList.add('pre', cls); if (delay) el.style.transitionDelay = delay + 'ms'; io.observe(el);
    };
    $$('.record').forEach(function (r, i) { var odd = i % 2 === 0; add(r.querySelector('.record-media'), odd ? 'a-left' : 'a-right', 0); add(r.querySelector('.record-copy'), odd ? 'a-right' : 'a-left', 120); });
    $$('.acronym').forEach(function (p) { [].forEach.call(p.children, function (c, i) { add(c, 'a-flip', i * 110); }); });
    $$('.cats-row').forEach(function (p) { [].forEach.call(p.children, function (c, i) { add(c, 'a-pop', i * 70); }); });
    $$('.prods,.combo-grid,.news,.vids,.opts,.ali-list,.deliver,.do-list,.team,.facts,.steps,.cats,.timeline,.values,.trust').forEach(function (p) { [].forEach.call(p.children, function (c, i) { add(c, 'a-up', Math.min(i, 10) * 100); }); });
    $$('.sec-head,.sec-title').forEach(function (el) { add(el, 'a-up', 0); });
    $$('.anim-left').forEach(function (el) { add(el, 'a-left', 0); });
    $$('.anim-right').forEach(function (el) { add(el, 'a-right', 0); });
    $$('.anim-zoom').forEach(function (el) { add(el, 'a-zoom', 0); });
    $$('.facts b').forEach(function (b) {
      var txt = b.textContent.trim(); if (!/^\d{1,3}(\D|$)/.test(txt)) return; b.dataset.final = txt;
      var host = b.closest('.pre'); if (host) host._count = b;
    });
  }
  var tl = $('.timeline'), medias = $$('.record-media .main'), ticking = false;
  function onScroll() {
    ticking = false;
    var h = document.documentElement.scrollHeight - innerHeight; bar.style.transform = 'scaleX(' + (h > 0 ? scrollY / h : 0) + ')';
    activeNav();
    if (reduce) return;
    if (tl) { var r = tl.getBoundingClientRect(); tl.style.setProperty('--tl', Math.max(0, Math.min(1, (innerHeight * .75 - r.top) / r.height)).toFixed(3)); }
    medias.forEach(function (m) { var r = m.getBoundingClientRect(); if (r.bottom < 0 || r.top > innerHeight) return; m.style.transform = 'translateY(' + (((r.top + r.height / 2 - innerHeight / 2) / innerHeight) * -30).toFixed(1) + 'px)'; });
  }
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  addEventListener('resize', onScroll); onScroll();
})();
