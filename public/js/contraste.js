// Mide el contraste de /estilo leyendo los colores ya aplicados (getComputedStyle).
// Estaba en línea en estilo.blade.php; pasó a archivo el 2026-10-14 para que la
// política de contenido (CSP) no tenga que permitir scripts en línea.
    (function () {
        var tabla = document.getElementById('sa-contraste');
        if (!tabla) { return; }

        var raiz = getComputedStyle(document.documentElement);

        function aRgb(color) {
            var m = color.replace(/\s/g, '').match(/^rgba?\((\d+),(\d+),(\d+)(?:,([\d.]+))?\)$/i);
            if (m) { return [+m[1], +m[2], +m[3], m[4] === undefined ? 1 : +m[4]]; }

            var h = color.trim().replace('#', '');
            if (h.length === 3) { h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2]; }
            return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16), 1];
        }

        function valor(nombre) {
            return nombre.indexOf('--') === 0 ? raiz.getPropertyValue(nombre).trim() : nombre;
        }

        /* Un color translucido no se puede medir solo: se compone antes sobre su fondo. */
        function sobre(fg, bg) {
            if (fg[3] >= 1) { return fg; }
            return [0, 1, 2].map(function (i) { return fg[3] * fg[i] + (1 - fg[3]) * bg[i]; });
        }

        function luminancia(rgb) {
            var c = rgb.slice(0, 3).map(function (v) {
                v = v / 255;
                return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
            });
            return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
        }

        function medir() {
            raiz = getComputedStyle(document.documentElement);

            Array.prototype.forEach.call(tabla.rows, function (fila) {
                var bg = aRgb(valor(fila.dataset.bg));
                var fg = sobre(aRgb(valor(fila.dataset.fg)), bg);

                var a = luminancia(fg), b = luminancia(bg);
                var ratio = (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
                var minimo = fila.dataset.grande ? 3 : 4.5;

                fila.querySelector('[data-ratio]').textContent = ratio.toFixed(2).replace('.', ',');

                var celda = fila.querySelector('[data-veredicto]');
                var pasa = ratio >= minimo;
                var texto = ratio >= 7 ? 'AAA' : (pasa ? 'AA' : 'no pasa');

                celda.innerHTML = '';
                var badge = document.createElement('span');
                badge.className = 'sa-badge ' + (pasa ? 'sa-badge--pasa' : 'sa-badge--falla');
                badge.textContent = texto;
                celda.appendChild(badge);
            });
        }

        medir();
    })();
