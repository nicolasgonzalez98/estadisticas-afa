/*
 * ⭐ El buscador de la barra (1.8 del plan, ✔ Nico 2026-12-29: «Campo en la barra»).
 *
 * Mientras se escribe (desde 2 letras, 200 ms después de la última tecla) pide a
 * `/buscar/sugerencias?q=` un pedacito de HTML y lo pone debajo del campo. Patrón «combobox» de
 * ARIA: el foco se queda en el campo; las flechas marcan una opción (`aria-activedescendant`),
 * Enter la abre y Escape cierra. Enter sin opción marcada manda el formulario a /buscar. Una línea
 * escondida (`aria-live`) dice cuántos resultados hay, para quien usa lector de pantalla.
 *
 * ⚠️ MEJORA PROGRESIVA: sin JS el campo es un formulario GET a /buscar y anda igual. Si un pedido
 * falla, simplemente no aparecen sugerencias.
 */
(function () {
    'use strict';

    var MINIMO = 2;
    var ESPERA = 200;

    if (!window.fetch) return;

    Array.prototype.forEach.call(document.querySelectorAll('form.sa-buscador'), function (form) {
        var input = form.querySelector('.sa-buscador__input');
        var caja = form.querySelector('.sa-buscador__sugerencias');
        var estado = form.querySelector('[data-buscador-estado]');
        var url = form.getAttribute('data-sugerencias');
        if (!input || !caja || !url) return;

        var espera = null;
        var enCurso = null;
        var activa = -1;

        function opciones() {
            return Array.prototype.slice.call(caja.querySelectorAll('a[role="option"]'));
        }

        function cerrar() {
            caja.hidden = true;
            caja.innerHTML = '';
            activa = -1;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
        }

        function marcar(i) {
            var os = opciones();
            activa = i;
            os.forEach(function (o, j) { o.setAttribute('aria-selected', j === i ? 'true' : 'false'); });
            if (os[i]) {
                input.setAttribute('aria-activedescendant', os[i].id);
                os[i].scrollIntoView({ block: 'nearest' });
            } else {
                input.removeAttribute('aria-activedescendant');
            }
        }

        function pedir(q) {
            if (enCurso) enCurso.abort();
            enCurso = window.AbortController ? new AbortController() : null;

            fetch(url + '?q=' + encodeURIComponent(q), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: enCurso ? enCurso.signal : undefined
            })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) {
                    // Si mientras tanto se borró el campo, no se abre nada.
                    if (input.value.trim().length < MINIMO) { cerrar(); return; }
                    caja.innerHTML = html;
                    var lista = caja.querySelector('[role="listbox"]');
                    if (!lista) { cerrar(); return; }
                    caja.hidden = false;
                    activa = -1;
                    input.setAttribute('aria-expanded', 'true');
                    input.removeAttribute('aria-activedescendant');
                    var total = parseInt(lista.getAttribute('data-total'), 10) || 0;
                    if (estado) {
                        estado.textContent = total === 0 ? 'Ningún resultado.'
                            : (total === 1 ? 'Un resultado.' : total + ' resultados.') + ' Usá las flechas para elegir.';
                    }
                })
                .catch(function (e) { if (!e || e.name !== 'AbortError') cerrar(); });
        }

        input.addEventListener('input', function () {
            clearTimeout(espera);
            var q = input.value.trim();
            if (q.length < MINIMO) {
                if (enCurso) enCurso.abort();
                cerrar();
                return;
            }
            espera = setTimeout(function () { pedir(q); }, ESPERA);
        });

        input.addEventListener('keydown', function (e) {
            if (caja.hidden) return;
            var os = opciones();
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                marcar(activa + 1 >= os.length ? 0 : activa + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                marcar(activa - 1 < 0 ? os.length - 1 : activa - 1);
            } else if (e.key === 'Enter' && os[activa]) {
                e.preventDefault();
                window.location.assign(os[activa].href);
            } else if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                cerrar();
            }
        });

        // Al tocar una sugerencia el foco se queda en el campo: si no, el `focusout` de abajo cerraría
        // la lista antes de que llegue el clic (Safari no enfoca los enlaces al hacer clic).
        caja.addEventListener('mousedown', function (e) { e.preventDefault(); });

        // Se cierra al salir del buscador (con el mouse o con Tab).
        document.addEventListener('click', function (e) { if (!form.contains(e.target)) cerrar(); });
        form.addEventListener('focusout', function (e) {
            if (!e.relatedTarget || !form.contains(e.relatedTarget)) {
                setTimeout(function () { if (!form.contains(document.activeElement)) cerrar(); }, 0);
            }
        });
    });
})();
