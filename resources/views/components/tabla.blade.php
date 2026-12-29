@props(['sticky' => false, 'caption' => null])

{{--
    TABLA DENSA (posiciones, plantel, historial).

    Dos reglas que no se negocian:
      - Sin scroll horizontal (✔ Nico, 2026-12-28): la tabla entra en el ancho. Las columnas que
        sobran en pantalla angosta llevan `.sa-solo-ancho` en su <th> y en cada <td>, y se esconden.
      - `sticky` fija la primera columna, que en pantalla chica es lo unico que te dice de
        que fila estas leyendo. Los numeros van con `tabular-nums` desde el CSS.
--}}
<div {{ $attributes->merge(['class' => 'sa-scroll']) }}>
    <table class="sa-table @if ($sticky) sa-table--sticky @endif">
        @if ($caption)
            <caption>{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>
