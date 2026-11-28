@props(['titulo', 'cifra' => null])

{{--
    EL RECUADRO DE UN REGISTRO (✔ Nico, 2026-10-06, con lahistoriariver.com como referencia).
    Un cuadro con su título a la izquierda y su cifra a la derecha, y adentro el listado.
    Lo usan `/historiales` (con `<x-historial-tabla>`) y `/jugadores` (con `.sa-registro`).

    - `cifra`: texto o HTML a la derecha del título («174 rivales»). Va con `aria-live` porque
      los filtros en vivo la cambian sin recargar.
    - slot `bajada`: una línea chica debajo del título (opcional).
    - El slot principal va pegado a los bordes (una tabla o una lista). Lo que necesite margen
      —un estado vacío, la paginación— va en `.sa-recuadro__margen`.
--}}
<div {{ $attributes->merge(['class' => 'sa-recuadro']) }}>
    <div class="sa-recuadro__cabeza">
        <h2 class="sa-recuadro__titulo">{{ $titulo }}</h2>
        @if ($cifra !== null)
            <p class="sa-recuadro__cifra" aria-live="polite">{{ $cifra }}</p>
        @endif
    </div>

    @isset($bajada)
        <div class="sa-recuadro__bajada">{{ $bajada }}</div>
    @endisset

    {{ $slot }}
</div>
