/**
 * El tema claro u oscuro (✔ Nico, 2026-10-25).
 *
 * Sin elección, el sitio sigue al tema del sistema (CSS, `prefers-color-scheme`). El botón
 * `.sa-tema` pasa al otro y lo guarda en el navegador (`localStorage`, clave `sa-tema`): no es
 * una cookie y no sale de la compu del visitante. La elección va en `data-theme` de <html>.
 *
 * Se carga en el <head> sin `defer` a propósito: tiene que poner el tema antes de que se dibuje
 * la página, si no se ve un destello del otro. Es chico y no toca el DOM salvo <html>.
 * Va en un archivo y no en línea porque la CSP no deja correr scripts en línea.
 */
(function () {
    var html = document.documentElement;
    var CLAVE = 'sa-tema';
    var sistema = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    try {
        var guardado = window.localStorage.getItem(CLAVE);
        if (guardado === 'light' || guardado === 'dark') {
            html.setAttribute('data-theme', guardado);
        }
    } catch (e) {
        // Sin acceso al almacenamiento (ventana privada, sitio bloqueado): sigue al sistema.
    }

    html.classList.add('sa-js-tema');

    // ⭐ El menú del celular (✔ Nico, 2026-10-26: «al cambiar de página se ve uno o dos segundos el
    // menú desplegado»). Lo esconde la clase `sa-js-nav`, y si la pusiera `nav.js` (que va con
    // `defer`) el menú se vería entero hasta que termine de leerse la página. Se pone acá, antes de
    // dibujar. Si `nav.js` no llegó a correr, se saca al terminar de cargar: sin él, el botón
    // «Menú» no hace nada y el menú tiene que verse entero, como sin JavaScript.
    html.classList.add('sa-js-nav');
    window.addEventListener('load', function () {
        if (!window.saNavListo) {
            html.classList.remove('sa-js-nav');
        }
    });

    function oscuro() {
        var elegido = html.getAttribute('data-theme');
        if (elegido) {
            return elegido === 'dark';
        }
        return !!(sistema && sistema.matches);
    }

    function rotular() {
        var texto = oscuro() ? 'Usar el tema claro' : 'Usar el tema oscuro';
        document.querySelectorAll('.sa-tema').forEach(function (boton) {
            boton.setAttribute('aria-label', texto);
            boton.setAttribute('title', texto);
        });
    }

    document.addEventListener('click', function (evento) {
        var boton = evento.target.closest ? evento.target.closest('.sa-tema') : null;
        if (!boton) {
            return;
        }
        var nuevo = oscuro() ? 'light' : 'dark';
        html.setAttribute('data-theme', nuevo);
        try {
            window.localStorage.setItem(CLAVE, nuevo);
        } catch (e) {
            // No se pudo guardar: el cambio vale hasta que se cierre la página.
        }
        rotular();
    });

    document.addEventListener('DOMContentLoaded', rotular);
    if (sistema && sistema.addEventListener) {
        sistema.addEventListener('change', rotular);
    }
})();
