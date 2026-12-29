@props(['secciones'])

{{--
    LAS SECCIONES DE LA PORTADA (✔ Nico, 2026-12-29: «Secciones con su cifra»). Cada sección es una
    tarjeta que entera es el enlace: el nombre con la flecha, la cifra grande y el rótulo gris, y un
    detalle si hace falta. La principal (Partidos) ocupa dos columnas: es la puerta de entrada.

    `secciones`: [['nombre', 'href', 'cifra' (int), 'rotulo', 'detalle' (opcional), 'principal' (opcional)]].
--}}
<ul class="sa-secciones">
    @foreach ($secciones as $s)
        <li @class(['sa-secciones__item', 'sa-secciones__item--principal' => $s['principal'] ?? false])>
            <a class="sa-secciones__enlace" href="{{ $s['href'] }}">
                <span class="sa-secciones__nombre">{{ $s['nombre'] }}</span>
                <span class="sa-secciones__cifra">{{ number_format($s['cifra'], 0, ',', '.') }}</span>
                <span class="sa-secciones__rotulo">{{ $s['rotulo'] }}</span>
                @if (filled($s['detalle'] ?? null))
                    <span class="sa-secciones__detalle">{{ $s['detalle'] }}</span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
