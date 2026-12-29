/*
 * ⭐ Filtros en vivo, sin recargar la página. Copiado de Archivo Quemero (2026-12-28), donde Nico
 * eligió esta variante entre dos muestras («me gustó más la 2, sin recargar», 2026-09-29).
 *
 * Aplica a todo formulario de filtros del sitio (`.sa-form--filtros`, `.sa-form--indice`):
 * - un <select> filtra apenas cambia;
 * - un buscador filtra 350 ms después de la última tecla (debounce), no con cada letra;
 * - el «Limpiar» (`a.is-suave` dentro del form) también, sin volver arriba.
 * Pide la página nueva por detrás y reemplaza sólo el <main>; la URL cambia igual, así que cada
 * resultado sigue teniendo su dirección propia (compartible e indexable, que es la razón por la
 * que los filtros son formularios GET).
 *
 * ⚠️ MEJORA PROGRESIVA: el HTML no cambia. Sin JS los formularios andan como siempre, con su
 * botón. El botón se esconde sólo cuando este script corrió (clase `sa-js-filtros` en <html>).
 * Si algo falla (red, respuesta rara), se cae a la navegación normal: nunca deja la página
 * a medio filtrar.
 */
(function () {
    'use strict';

    var SELECTOR = 'form.sa-form--filtros, form.sa-form--indice';
    var ESPERA = 350;

    if (!window.fetch || !window.DOMParser || !window.history.pushState) return;

    document.documentElement.classList.add('sa-js-filtros');

    /* La URL que resultaría de enviar el form, sin los campos vacíos (?rival=&orden= ensucia). */
    function urlDe(form) {
        var params = new URLSearchParams();
        new FormData(form).forEach(function (v, k) { if (v !== '') params.append(k, v); });
        var base = (form.getAttribute('action') || location.pathname).split('?')[0];
        var q = params.toString();
        return base + (q ? '?' + q : '');
    }

    var enCurso = null;

    function filtrar(form, escribiendo) {
        cargar(urlDe(form), escribiendo, null);
    }

    /* Trae `url` por detrás y reemplaza el <main>. `foco`: el id del campo que queda enfocado
       cuando el que tenía el foco desaparece (el «Limpiar», que no está en la página sin filtros). */
    function cargar(url, escribiendo, foco) {
        var main = document.querySelector('main.sa-shell');
        if (!main) { location.assign(url); return; }

        if (enCurso) enCurso.abort();
        enCurso = new AbortController();
        main.setAttribute('aria-busy', 'true');

        fetch(url, { signal: enCurso.signal })
            .then(function (r) { return r.text().then(function (t) { return [r.url, t]; }); })
            .then(function (par) {
                var doc = new DOMParser().parseFromString(par[1], 'text/html');
                var nuevo = doc.querySelector('main.sa-shell');
                if (!nuevo) { location.assign(url); return; }

                // ⚠️ Si se siguió escribiendo mientras llegaba la respuesta, el campo del server
                // trae el texto viejo: se conserva lo que la persona tiene tipeado AHORA (y el
                // debounce pendiente vuelve a filtrar con eso).
                var activo = document.activeElement;
                var vivo = activo && activo.id && main.contains(activo)
                    ? { id: activo.id, valor: activo.value, pos: activo.tagName === 'INPUT' ? activo.selectionStart : null }
                    : null;

                main.innerHTML = nuevo.innerHTML;
                document.title = doc.title;
                // Mientras se escribe no se llena el historial con una entrada por letra.
                history[escribiendo ? 'replaceState' : 'pushState']({ sa: 1 }, '', par[0]);
                enPantalla = direccion(new URL(par[0], location.href));

                if (!vivo && foco && document.getElementById(foco)) {
                    document.getElementById(foco).focus({ preventScroll: true });
                }
                if (vivo) {
                    var campo = document.getElementById(vivo.id);
                    if (campo) {
                        if (campo.tagName === 'INPUT') campo.value = vivo.valor;
                        campo.focus({ preventScroll: true });
                        if (vivo.pos != null && campo.setSelectionRange) campo.setSelectionRange(vivo.pos, vivo.pos);
                    }
                }
            })
            .catch(function (e) { if (e.name !== 'AbortError') location.assign(url); })
            .finally(function () { main.removeAttribute('aria-busy'); });
    }

    /* Atrás/adelante: si el <main> que hay en pantalla no es el de esa dirección, se recarga.
       ⛔ Sólo si cambió la ruta o los filtros: saltar a un ancla de la misma página («Saltar al
       contenido», las pestañas de una ficha, «#partidos») también dispara `popstate`, y antes
       eso recargaba la página entera (encontrado el 2026-10-14). */
    function direccion(u) { return u.pathname + u.search; }
    var enPantalla = direccion(location);
    window.addEventListener('popstate', function () {
        if (direccion(location) !== enPantalla) location.reload();
    });

    /* Delegado en el documento: sigue andando después de reemplazar el <main>. */
    var timer = null;

    document.addEventListener('change', function (e) {
        var form = e.target.closest && e.target.closest(SELECTOR);
        if (form && e.target.tagName === 'SELECT') filtrar(form, false);
    });

    document.addEventListener('input', function (e) {
        var form = e.target.closest && e.target.closest(SELECTOR);
        if (!form || e.target.tagName !== 'INPUT') return;
        clearTimeout(timer);
        timer = setTimeout(function () { filtrar(form, true); }, ESPERA);
    });

    /* ✔ Nico (2026-10-11): «Limpiar» tampoco recarga, así la página no salta para arriba. Sólo un
       clic común: con Ctrl, Shift o el botón del medio sigue abriendo en otra pestaña. */
    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('a.is-suave');
        var form = link && link.closest(SELECTOR);
        if (!form || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        clearTimeout(timer);
        var primero = form.querySelector('select[id], input[id]');
        cargar(link.href, false, primero ? primero.id : null);
    });

    /* Enter en el buscador: filtra ya, sin esperar el debounce ni recargar. */
    document.addEventListener('submit', function (e) {
        var form = e.target.closest && e.target.closest(SELECTOR);
        if (!form) return;
        e.preventDefault();
        clearTimeout(timer);
        filtrar(form, false);
    });
})();
