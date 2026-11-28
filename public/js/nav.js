/*
 * ⭐ El menú principal (✔ Nico, 2026-10-06: «al hacer hover expande, muevo el mouse y se cierra;
 * si hago clic se abre y no se cierra»; y en mobile «queda abierto mostrando todo»).
 *
 * PC: cada desplegable se abre con hover o con clic. Se cierra al sacar el mouse, pero con un
 * margen (CIERRE ms) para poder bajar hasta las opciones; también con clic afuera, con Escape
 * (devuelve el foco al título) o cuando el foco sale del grupo. Abierto hay uno solo.
 * Mobile: el botón «Menú» muestra u oculta el menú entero; los grupos van siempre abiertos,
 * con su título como rótulo.
 *
 * ⚠️ MEJORA PROGRESIVA, igual que `filtros-vivos.js`: sin JS el menú sigue andando con CSS
 * (`:hover`/`:focus-within`) y en mobile se ve entero. Todo lo de acá depende de la clase
 * `sa-js-nav` en <html>.
 */
(function () {
    'use strict';

    var CIERRE = 300;
    var MOBILE = window.matchMedia('(max-width: 720px)');

    var masthead = document.querySelector('.sa-masthead');
    var toggle = document.querySelector('.sa-nav__toggle');
    var grupos = Array.prototype.slice.call(document.querySelectorAll('.sa-nav__grupo'));
    if (!masthead || !toggle) return;

    // La clase ya la puso `tema.js` en el <head>, para que el menú del celular no se vea abierto
    // mientras carga la página. Esto avisa que el menú anda; si no, `tema.js` la saca.
    document.documentElement.classList.add('sa-js-nav');
    window.saNavListo = true;

    function abrir(grupo) {
        grupos.forEach(function (g) { if (g !== grupo) cerrar(g); });
        clearTimeout(grupo._cierre);
        grupo.classList.add('is-abierto');
        grupo.querySelector('.sa-nav__grupo-head').setAttribute('aria-expanded', 'true');
    }

    function cerrar(grupo) {
        clearTimeout(grupo._cierre);
        grupo.classList.remove('is-abierto');
        if (!MOBILE.matches) grupo.querySelector('.sa-nav__grupo-head').setAttribute('aria-expanded', 'false');
    }

    function cerrarTodos() { grupos.forEach(cerrar); }

    grupos.forEach(function (grupo) {
        var head = grupo.querySelector('.sa-nav__grupo-head');

        // Si el hover acaba de abrirlo, el clic que sigue lo deja abierto: si no, el mismo gesto
        // de «apuntar y clickear» lo abriría y lo cerraría.
        head.addEventListener('click', function () {
            var recienPorHover = grupo._hover && Date.now() - grupo._hover < 800;
            grupo._hover = 0;
            if (grupo.classList.contains('is-abierto') && !recienPorHover) cerrar(grupo); else abrir(grupo);
        });

        // El hover sólo existe en PC: en mobile el grupo es un acordeón que se toca.
        grupo.addEventListener('mouseenter', function () {
            if (MOBILE.matches) return;
            if (!grupo.classList.contains('is-abierto')) grupo._hover = Date.now();
            abrir(grupo);
        });
        grupo.addEventListener('mouseleave', function () {
            if (MOBILE.matches) return;
            grupo._cierre = setTimeout(function () { cerrar(grupo); }, CIERRE);
        });

        grupo.addEventListener('focusout', function (e) {
            if (!MOBILE.matches && !grupo.contains(e.relatedTarget)) cerrar(grupo);
        });

        grupo.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && grupo.classList.contains('is-abierto')) {
                cerrar(grupo);
                head.focus();
            }
        });
    });

    // ✔ Nico (2026-10-27): con el menú abierto, el scroll movía la página de atrás. `sa-menu-abierto`
    // en <html> la deja quieta mientras tanto (site.css).
    function menuMobile(abierto) {
        masthead.classList.toggle('is-menu-abierto', abierto);
        document.documentElement.classList.toggle('sa-menu-abierto', abierto);
        toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        if (!abierto) cerrarTodos();
    }

    toggle.addEventListener('click', function () {
        menuMobile(!masthead.classList.contains('is-menu-abierto'));
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.sa-nav__grupo') && !MOBILE.matches) cerrarTodos();
        if (MOBILE.matches && !masthead.contains(e.target)) menuMobile(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && MOBILE.matches && masthead.classList.contains('is-menu-abierto')) {
            menuMobile(false);
            toggle.focus();
        }
    });

    // En mobile los grupos se muestran siempre abiertos, con su título como rótulo: el botón
    // del título se deshabilita para que no quede un control que no hace nada.
    function modo() {
        grupos.forEach(function (grupo) {
            var head = grupo.querySelector('.sa-nav__grupo-head');
            head.disabled = MOBILE.matches;
            if (MOBILE.matches) head.removeAttribute('aria-expanded'); else head.setAttribute('aria-expanded', 'false');
        });
    }
    modo();

    // ⭐ El menú queda fijo arriba al bajar (✔ Nico, 2026-10-07). La cabecera es `sticky` con
    // un `top` negativo igual al alto de la banda roja: la banda se va con la página y la barra
    // clara se queda. El alto se mide acá porque depende del ancho (el nombre puede partirse).
    var banda = masthead.querySelector('.sa-masthead__inner');
    function medir() { document.documentElement.style.setProperty('--sa-banda-alto', banda.offsetHeight + 'px'); }
    medir();
    window.addEventListener('resize', medir);

    // ✔ Nico (2026-10-09): cuando la banda ya se fue, la barra muestra el nombre del sitio.
    var pendiente = false;
    function pegada() {
        pendiente = false;
        masthead.classList.toggle('is-pegada', !MOBILE.matches && window.scrollY >= banda.offsetHeight);
    }
    window.addEventListener('scroll', function () {
        if (!pendiente) { pendiente = true; window.requestAnimationFrame(pegada); }
    }, { passive: true });
    pegada();

    // «Saltar al contenido» (paquete A3, 2026-10-14): el salto al ancla mueve la página pero no
    // siempre el foco, y entonces el Tab siguiente vuelve al menú. Se lo pasa a mano al <main>.
    var saltar = document.querySelector('.sa-saltar');
    var contenido = document.getElementById('contenido');
    if (saltar && contenido) {
        // Después del salto: si se hace antes, el propio salto del navegador lo deshace.
        saltar.addEventListener('click', function () { setTimeout(function () { contenido.focus(); }, 0); });
    }

    // Un enlace a un desplegable cerrado (`/estadios#amistosos`, ✔ Nico 2026-10-25) llega con
    // el desplegable abierto: si no, se ve sólo el título y parece que no hay nada.
    function abrirDestino() {
        var destino = window.location.hash && document.getElementById(window.location.hash.slice(1));
        if (destino && destino.tagName === 'DETAILS') { destino.open = true; }
    }
    abrirDestino();
    window.addEventListener('hashchange', abrirDestino);

    // Al pasar de mobile a PC (o al revés) no puede quedar nada a medio abrir.
    MOBILE.addEventListener('change', function () { menuMobile(false); modo(); medir(); });
})();
