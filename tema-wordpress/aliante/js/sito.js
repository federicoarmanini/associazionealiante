(function () {
  // Menu mobile
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('menu');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var aperto = nav.classList.toggle('aperto');
      btn.setAttribute('aria-expanded', aperto);
    });
  }

  // Sottomenu (click/tastiera, chiusura con Esc o click fuori)
  var voci = document.querySelectorAll('.nav button.voce');
  function chiudiTutti(tranne) {
    voci.forEach(function (v) {
      if (v === tranne) return;
      v.setAttribute('aria-expanded', 'false');
      document.getElementById(v.getAttribute('aria-controls')).hidden = true;
    });
  }
  voci.forEach(function (v) {
    v.addEventListener('click', function (e) {
      e.stopPropagation();
      var apri = v.getAttribute('aria-expanded') !== 'true';
      chiudiTutti(v);
      v.setAttribute('aria-expanded', apri);
      document.getElementById(v.getAttribute('aria-controls')).hidden = !apri;
    });
  });
  document.addEventListener('click', function (e) { if (nav && !nav.contains(e.target)) chiudiTutti(); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var aperta = document.querySelector('.nav button.voce[aria-expanded="true"]');
    chiudiTutti();
    if (aperta) aperta.focus();
  });

  // Carosello senza scorrimento automatico (solo in homepage)
  var lista = document.getElementById('slides');
  if (lista) {
    var slides = lista.children;
    var titolo = document.getElementById('slide-titolo');
    var conta = document.getElementById('slide-conta');
    var corrente = 0;
    var aggiorna = function (i) {
      corrente = i;
      titolo.textContent = slides[i].dataset.titolo;
      titolo.href = slides[i].dataset.href;
      conta.textContent = (i + 1) + ' di ' + slides.length;
      for (var k = 0; k < slides.length; k++) {
        slides[k].setAttribute('aria-hidden', k !== i);
        slides[k].querySelector('a').tabIndex = k === i ? 0 : -1;
      }
    };
    var vai = function (i) {
      i = (i + slides.length) % slides.length;
      lista.scrollTo({ left: lista.clientWidth * i, behavior: 'smooth' });
      aggiorna(i);
    };
    document.getElementById('prec').addEventListener('click', function () { vai(corrente - 1); });
    document.getElementById('succ').addEventListener('click', function () { vai(corrente + 1); });
    var t;
    lista.addEventListener('scroll', function () {
      clearTimeout(t);
      t = setTimeout(function () {
        var i = Math.round(lista.scrollLeft / lista.clientWidth);
        if (i !== corrente) aggiorna(i);
      }, 80);
    });
    aggiorna(0);
  }

  // Copia codice fiscale / IBAN
  document.querySelectorAll('.copia').forEach(function (b) {
    b.addEventListener('click', function () {
      var testo = document.getElementById(b.dataset.copia).textContent.replace(/\s/g, '');
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(testo).then(function () {
        b.textContent = 'Copiato';
        b.setAttribute('data-fatto', '');
        setTimeout(function () { b.textContent = 'Copia'; b.removeAttribute('data-fatto'); }, 2000);
      }, function () {});
    });
  });

  // Dopo l'invio del modulo, porta il focus sull'esito così viene letto subito.
  var esito = document.querySelector('.modulo-esito');
  // (dopo il caricamento: il salto a #modulo altrimenti toglie il focus).
  if (esito) window.addEventListener('load', function () { setTimeout(function () { esito.focus(); }, 0); });

  var anno = document.getElementById('anno');
  if (anno) anno.textContent = new Date().getFullYear();
})();
