@props(['sticky' => false, 'caption' => null])

{{--
    TABLA DENSA (posiciones, plantel, historial).

    Dos reglas que no se negocian:
      - La tabla scrollea DENTRO de su contenedor. El body de la pagina nunca scrollea al
        costado: eso rompe la lectura en mobile.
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
