@props(['tipo'])

{{--
    EL ÍCONO DE UN HECHO DEL PARTIDO (copiado de Archivo Quemero): gol, tarjeta, penal errado o
    cambio. El color va por clase, no en el SVG. Decorativo: el texto de al lado dice qué pasó.
--}}
<span class="sa-icono-evento is-{{ str_replace('_', '-', $tipo) }}" aria-hidden="true">
    @switch($tipo)
        @case('gol')
        @case('penal_convertido')
        @case('gol_en_contra')
            <x-icono nombre="ball-football" />
            @break
        @case('penal_errado')
            <x-icono nombre="ball-football-off" />
            @break
        @case('amarilla')
        @case('roja')
            <x-icono nombre="rectangle-vertical" />
            @break
        @case('segunda_amarilla')
            <x-icono nombre="rectangle-vertical" class="is-primera" />
            <x-icono nombre="rectangle-vertical" class="is-segunda" />
            @break
        @case('cambio')
            <x-icono nombre="arrows-transfer-up-down" />
            @break
    @endswitch
</span>
